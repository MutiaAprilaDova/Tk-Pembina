  </main>
  <?php
  $icons = [
      'fb' => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5a.5.5 0 0 1 .5-.5z"/>',
      'ig' => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.6"/><path d="M16.8 7.2h.01"/>',
      'yt' => '<rect x="3" y="6" width="18" height="12" rx="4"/><path d="M10.5 9.5v5l4.2-2.5z"/>',
      'x' => '<path d="M5 4l14 16M19 4L5 20"/>',
      'tel' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
      'at' => '<circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/>',
      'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
  ];
  $renderIcon = static fn(string $name): string =>
      '<svg class="s" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">'
      . $icons[$name]
      . '</svg>';

  $socialLinks = [
      'fb' => ['setting' => 'footer_facebook', 'label' => 'Facebook'],
      'ig' => ['setting' => 'footer_instagram', 'label' => 'Instagram'],
      'yt' => ['setting' => 'footer_youtube', 'label' => 'Youtube'],
      'x' => ['setting' => 'footer_x', 'label' => 'X'],
  ];

  $linkColumns = [
      ['title' => 'footer_col1', 'links' => 'c1', 'count' => 4, 'fallback' => '[judul kolom 1]'],
      ['title' => 'footer_col2', 'links' => 'c2', 'count' => 4, 'fallback' => '[judul kolom 2]'],
      ['title' => 'footer_col3', 'links' => 'c3', 'count' => 3, 'fallback' => '[judul kolom 3]'],
  ];

  $contactDetails = [
      ['icon' => 'tel', 'setting' => 'kontak_telepon', 'fallback' => '[telepon]'],
      ['icon' => 'at', 'setting' => 'kontak_email', 'fallback' => '[email]'],
      ['icon' => 'pin', 'setting' => 'kontak_alamat', 'fallback' => '[alamat]'],
  ];
  ?>
  <footer class="ft">
    <div class="ftw">
      <div class="fcta">
        <svg class="mb" viewBox="0 0 220 210" aria-hidden="true">
          <ellipse cx="112" cy="196" rx="66" ry="9" fill="#2A4DB0" opacity=".35"/>
          <rect x="104" y="120" width="16" height="76" rx="4" fill="#2A4DB0"/>
          <path d="M52 130V90a58 58 0 0 1 116 0v40z" fill="#9DB8FF"/>
          <path d="M52 130V90a58 58 0 0 1 20-44c-14 12-20 28-20 44z" fill="#C4D5FF"/>
          <rect x="86" y="82" width="70" height="9" rx="4.5" fill="#2A4DB0"/>
          <rect x="170" y="22" width="6" height="70" rx="3" fill="#2A4DB0"/>
          <rect x="176" y="24" width="26" height="18" rx="4" fill="#FFD54F"/>
          <g transform="rotate(-8 50 120)">
            <rect x="6" y="92" width="78" height="62" rx="8" fill="#E8C98F"/>
            <rect x="14" y="74" width="56" height="44" rx="5" fill="#F4F6FB"/>
            <rect x="22" y="84" width="34" height="5" rx="2.5" fill="#6C8FEA"/>
            <rect x="22" y="96" width="26" height="5" rx="2.5" fill="#6C8FEA"/>
          </g>
        </svg>

        <div>
          <form class="fem" method="post" action="<?= e(url('langganan.php')) ?>">
            <?= csrf_field() ?>
            <span aria-hidden="true"><?= $renderIcon('at') ?></span>
            <label class="sr" for="fm">Email</label>
            <input
              id="fm"
              name="email"
              type="email"
              placeholder="<?= e(s('footer_email_ph', '[placeholder email]')) ?>"
              required
            >
            <button class="fbtn" type="submit"><?= e(s('footer_btn', '[teks tombol]')) ?></button>
          </form>
          <p><?= e(s('footer_support', '[teks pendukung]')) ?></p>
        </div>
      </div>

      <div class="fcard">
        <div class="fgrid">
          <div>
            <div class="flogo"><i></i><?= e(SITE_NAME) ?></div>
            <p class="fdesc"><?= e(s('footer_desc', '[deskripsi singkat sekolah]')) ?></p>
            <div class="fsoc">
              <?php foreach ($socialLinks as $icon => $social): ?>
                <a href="<?= e(s($social['setting'], '#')) ?>" aria-label="<?= e($social['label']) ?>"><?= $renderIcon($icon) ?></a>
              <?php endforeach; ?>
            </div>
          </div>

          <?php foreach ($linkColumns as $column): ?>
            <div>
              <b><?= e(s($column['title'], $column['fallback'])) ?></b>
              <?php for ($index = 1; $index <= $column['count']; $index++): ?>
                <a class="fk" href="<?= e(s("footer_{$column['links']}_url{$index}", '#')) ?>">
                  <?= e(s("footer_{$column['links']}_t{$index}", '[tautan]')) ?>
                </a>
              <?php endfor; ?>
            </div>
          <?php endforeach; ?>

          <div>
            <b>Kontak</b>
            <?php foreach ($contactDetails as $detail): ?>
              <span class="fi"><?= $renderIcon($detail['icon']) ?><?= e(s($detail['setting'], $detail['fallback'])) ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="fbot">
          <span>
            &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>.
            <?= e(s('footer_copy', '[hak cipta]')) ?>
          </span>
          <span class="fl">
            <?php for ($index = 1; $index <= 4; $index++): ?>
              <a href="<?= e(s("footer_b_url{$index}", '#')) ?>">
                <?= e(s("footer_b_t{$index}", '[tautan]')) ?>
              </a>
            <?php endfor; ?>
          </span>
        </div>
      </div>
    </div>
  </footer>
  <script src="<?= e(asset('js/app.js')) ?>"></script>
  </body>
  </html>
