<?php
/**
 * Pengelola data generik (tambah / ubah / hapus) untuk satu tabel.
 * Dipakai oleh halaman Program, Minat dan Bakat, Artikel, Galeri, Event, Guru, dan Sejarah.
 *
 * Contoh konfigurasi:
 *   $cfg = ['table'=>'galeri', 'singular'=>'foto', 'order'=>'id DESC',
 *           'fields'=>[ ['name'=>'nama','label'=>'Nama kegiatan','type'=>'text','required'=>true], ['name'=>'foto','label'=>'Foto','type'=>'image'] ],
 *           'meta'=>['kategori','tanggal'], 'auto'=>['tanggal'=>date('Y-m-d')]]
 * Jenis kolom: text, textarea, date, select (butuh 'options'), checkbox, image.
 * Nama tabel dan kolom berasal dari konfigurasi ini (bukan dari pengunjung), jadi aman dimasukkan ke SQL.
 */
declare(strict_types=1);

function crud_back(string $tab = ''): never { redirect($_SERVER['PHP_SELF'] . ($tab !== '' ? '?tab=' . urlencode($tab) : '')); }

function crud_handle(array $c, string $tab = ''): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_crud'] ?? '') !== $c['table']) return;
    if (!csrf_ok()) { flash('Sesi form habis. Coba lagi.', 'err'); crud_back($tab); }
    $t = $c['table']; $id = (int)($_POST['id'] ?? 0);
    try {
        if (($_POST['act'] ?? '') === 'delete') {
            $old = $id ? row("SELECT * FROM $t WHERE id = ?", [$id]) : null;
            if ($old) { foreach ($c['fields'] as $f) if ($f['type'] === 'image') delete_upload($old[$f['name']] ?? null); q("DELETE FROM $t WHERE id = ?", [$id]); flash('Data dihapus.'); }
            crud_back($tab);
        }
        $cols = []; $vals = []; $old = $id ? row("SELECT * FROM $t WHERE id = ?", [$id]) : null;
        foreach ($c['fields'] as $f) {
            $n = $f['name'];
            if ($f['type'] === 'image') {
                $up = save_upload($n);
                if ($up) { if ($old) delete_upload($old[$n] ?? null); $cols[] = $n; $vals[] = $up; }
                elseif ($old && isset($_POST['hapus_' . $n])) { delete_upload($old[$n] ?? null); $cols[] = $n; $vals[] = null; }
                continue;
            }
            $v = $f['type'] === 'checkbox' ? (isset($_POST[$n]) ? 1 : 0) : trim((string)($_POST[$n] ?? ''));
            if (!empty($f['required']) && $v === '') throw new RuntimeException('Kolom "' . $f['label'] . '" wajib diisi.');
            if ($f['type'] === 'select' && !in_array($v, array_keys($f['options']), true)) $v = (string)array_key_first($f['options']);
            if ($f['type'] === 'date' && $v === '') $v = null;
            $cols[] = $n; $vals[] = $v;
        }
        if ($old) {
            q("UPDATE $t SET " . implode(', ', array_map(fn($x) => "$x = ?", $cols)) . ' WHERE id = ?', [...$vals, $id]);
        } else {
            foreach (($c['auto'] ?? []) as $k => $v) { $cols[] = $k; $vals[] = $v; }
            q("INSERT INTO $t (" . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')', $vals);
        }
        flash('Data tersimpan.');
    } catch (RuntimeException $e) { flash($e->getMessage(), 'err'); }
    crud_back($tab);
}

function crud_render(array $c, string $tab = ''): void
{
    $t = $c['table']; $edit = isset($_GET['edit']) ? row("SELECT * FROM $t WHERE id = ?", [(int)$_GET['edit']]) : null;
    $items = rows("SELECT * FROM $t ORDER BY " . ($c['order'] ?? 'id DESC'));
    $label = $c['fields'][0]['name']; $img = null;
    foreach ($c['fields'] as $f) if ($f['type'] === 'image') $img = $f['name'];
    $self = $_SERVER['PHP_SELF'] . ($tab !== '' ? '?tab=' . urlencode($tab) : '');
    ?>
<div class="g rs crud" style="grid-template-columns:1.2fr 1fr;align-items:start">
  <div class="cd">
    <h3 style="margin-bottom:6px"><?= e($c['title']) ?> <span class="m">(<?= count($items) ?>)</span></h3>
    <?php if (!$items): ?><p class="m" style="padding:24px 0">Belum ada data. Tambahkan lewat formulir di sebelah kanan.</p><?php endif; ?>
    <?php foreach ($items as $r): ?>
      <div class="rowi">
        <?php if ($img): ?><?= foto($r[$img] ?? null, 'foto', '', 'width:72px;height:56px;min-height:0;font-size:10px;flex-shrink:0') ?><?php endif; ?>
        <div style="flex:1;min-width:0">
          <b><?= e($r[$label] ?: '(tanpa judul)') ?></b>
          <div class="m"><?php foreach (($c['meta'] ?? []) as $mk) { $v = $r[$mk] ?? ''; if ($v !== '' && $v !== null) echo e($mk === 'tanggal' ? tgl($v) : $v) . ' &middot; '; } ?></div>
        </div>
        <a class="ib" href="<?= e($self . (str_contains($self, '?') ? '&' : '?') . 'edit=' . $r['id']) ?>" aria-label="Ubah <?= e($r[$label]) ?>"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1-4L16 5l3 3L8 19z"/></svg></a>
        <form method="post" data-confirm="Hapus data ini?"><?= csrf_field() ?><input type="hidden" name="_crud" value="<?= e($t) ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="ib" aria-label="Hapus <?= e($r[$label]) ?>"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></button></form>
      </div>
    <?php endforeach; ?>
  </div>
  <form class="cd" method="post" enctype="multipart/form-data" id="form">
    <h3><?= $edit ? 'Ubah ' : 'Tambah ' ?><?= e($c['singular']) ?></h3>
    <?= csrf_field() ?><input type="hidden" name="_crud" value="<?= e($t) ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <?php foreach ($c['fields'] as $f): $n = $f['name']; $v = $edit[$n] ?? ($f['default'] ?? ''); $id = 'f_' . $t . '_' . $n; ?>
      <?php if ($f['type'] === 'checkbox'): ?>
        <div class="row" style="margin-top:16px"><label class="sw"><input type="checkbox" name="<?= e($n) ?>" id="<?= e($id) ?>" value="1" <?= ($edit ? !empty($edit[$n]) : true) ? 'checked' : '' ?>><span></span></label><label for="<?= e($id) ?>" style="margin:0;font-weight:600"><?= e($f['label']) ?></label></div>
      <?php else: ?>
        <label class="l" for="<?= e($id) ?>"><?= e($f['label']) ?></label>
        <?php if ($f['type'] === 'textarea'): ?><textarea class="in" id="<?= e($id) ?>" name="<?= e($n) ?>" rows="<?= (int)($f['rows'] ?? 4) ?>"><?= e($v) ?></textarea>
        <?php elseif ($f['type'] === 'select'): ?><select class="in" id="<?= e($id) ?>" name="<?= e($n) ?>"><?php foreach ($f['options'] as $ov => $ol): ?><option value="<?= e($ov) ?>" <?= (string)$v === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?></select>
        <?php elseif ($f['type'] === 'image'): ?>
          <?= foto($edit[$n] ?? null, 'foto', 'prev', 'height:120px;min-height:0;margin-bottom:8px') ?>
          <input class="in" type="file" id="<?= e($id) ?>" name="<?= e($n) ?>" accept="image/jpeg,image/png,image/webp,image/gif" data-preview>
          <p class="m" style="margin:4px 0 0">JPG, PNG, WEBP, atau GIF, maksimal 3 MB.<?= $edit ? ' Kosongkan bila tidak ingin mengganti foto.' : '' ?></p>
          <?php if (!empty($edit[$n])): ?><label class="row" style="margin-top:8px;font-weight:600"><input type="checkbox" name="hapus_<?= e($n) ?>" value="1" style="width:auto"> Hapus foto ini</label><?php endif; ?>
        <?php else: ?><input class="in" id="<?= e($id) ?>" name="<?= e($n) ?>" type="<?= $f['type'] === 'date' ? 'date' : 'text' ?>" value="<?= e($v) ?>" placeholder="<?= e($f['placeholder'] ?? '') ?>" <?= !empty($f['required']) ? 'required' : '' ?>>
        <?php endif; ?>
      <?php endif; ?>
    <?php endforeach; ?>
    <div class="row" style="margin-top:20px"><button class="b" type="submit">Simpan</button><?php if ($edit): ?><a class="b b2" href="<?= e($self) ?>">Batal</a><?php endif; ?></div>
  </form>
</div>
<?php
}

/* ---------- formulir pengaturan (tabel pengaturan) ---------- */
/** $groups = [ ['title'=>'..', 'fields'=>[ ['key'=>'visi','label'=>'Visi','type'=>'textarea'], ... ]], ... ] */
function settings_handle(string $id, array $groups): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_settings'] ?? '') !== $id) return;
    if (!csrf_ok()) { flash('Sesi form habis. Coba lagi.', 'err'); redirect($_SERVER['REQUEST_URI']); }
    try {
        foreach ($groups as $g) foreach ($g['fields'] as $f) {
            $k = $f['key'];
            if (($f['type'] ?? 'text') === 'image') {
                $up = save_upload($k);
                if ($up) { delete_upload(s($k) ?: null); set_setting($k, $up); }
                elseif (isset($_POST['hapus_' . $k]) && s($k) !== '') { delete_upload(s($k)); set_setting($k, ''); }
                continue;
            }
            set_setting($k, trim((string)($_POST[$k] ?? '')));
        }
        flash('Pengaturan tersimpan.');
    } catch (RuntimeException $e) { flash($e->getMessage(), 'err'); }
    redirect($_SERVER['REQUEST_URI']);
}
function settings_render(string $id, array $groups, string $button = 'Simpan'): void
{
    ?>
<form method="post" enctype="multipart/form-data" class="g" style="max-width:760px">
  <?= csrf_field() ?><input type="hidden" name="_settings" value="<?= e($id) ?>">
  <?php foreach ($groups as $g): ?>
    <fieldset class="cd fs"><?php if (!empty($g['title'])): ?><legend><?= e($g['title']) ?></legend><?php endif; ?>
      <?php foreach ($g['fields'] as $f): $k = $f['key']; $ty = $f['type'] ?? 'text'; $fid = 's_' . $k; ?>
        <label class="l" for="<?= e($fid) ?>"><?= e($f['label']) ?></label>
        <?php if ($ty === 'textarea'): ?><textarea class="in" id="<?= e($fid) ?>" name="<?= e($k) ?>" rows="<?= (int)($f['rows'] ?? 4) ?>" placeholder="<?= e($f['ph'] ?? '') ?>"><?= e(s($k)) ?></textarea>
        <?php elseif ($ty === 'image'): ?>
          <?= foto(s($k) ?: null, $f['label'], 'prev', 'height:150px;min-height:0;margin-bottom:8px') ?>
          <input class="in" type="file" id="<?= e($fid) ?>" name="<?= e($k) ?>" accept="image/jpeg,image/png,image/webp,image/gif" data-preview>
          <?php if (s($k) !== ''): ?><label class="row" style="margin-top:8px;font-weight:600"><input type="checkbox" name="hapus_<?= e($k) ?>" value="1" style="width:auto"> Hapus foto ini</label><?php endif; ?>
        <?php else: ?><input class="in" id="<?= e($fid) ?>" name="<?= e($k) ?>" value="<?= e(s($k)) ?>" placeholder="<?= e($f['ph'] ?? '') ?>"><?php endif; ?>
      <?php endforeach; ?>
    </fieldset>
  <?php endforeach; ?>
  <div><button class="b" type="submit"><?= e($button) ?></button></div>
</form>
<?php
}
