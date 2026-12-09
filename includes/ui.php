<?php
/** Potongan tampilan yang dipakai berulang di halaman pengunjung. */
declare(strict_types=1);

/** Bila data kosong, pakai $n kotak contoh supaya tampilan sesuai desain. */
function list_or(array $rows, int $n): array { return $rows ?: array_fill(0, $n, []); }

function ph_box(?string $file, string $label, int $h = 130, int $c = 1): string
{
    return foto($file, $label, 'c' . ((($c - 1) % 6) + 1), "min-height:{$h}px;height:{$h}px");
}

/** Kartu foto + judul. $r = baris data (boleh kosong untuk contoh). */
function kcard(array $r, int $i, string $href, string $label = 'foto kegiatan', int $h = 130, string $extra = '', string $attrs = ''): string
{
    return '<a class="card" href="' . e($href) . '"' . $attrs . '>' . ph_box($r['foto'] ?? null, $label, $h, $i + 1)
        . '<h3>' . e($r['nama'] ?? $r['judul'] ?? '[nama kegiatan]') . '</h3>' . $extra . '</a>';
}

function grid(int $n, array $items): string { return '<div class="grid g' . $n . '">' . implode('', $items) . '</div>'; }

function hero(string $t, string $s, ?array $chips = null, int $act = -1): string
{
    $ch = '';
    if ($chips) {
        $ch = '<nav class="chips" aria-label="Bagian profil">';
        foreach ($chips as $i => [$name, $file]) {
            $ch .= '<a class="chip' . ($i === $act ? ' on' : '') . '" href="' . e(url($file)) . '"' . ($i === $act ? ' aria-current="page"' : '') . '>' . e($name) . '</a>';
        }
        $ch .= '</nav>';
    }
    return '<section class="hero"><div class="w">' . ($chips ? '<p class="eyebrow" style="color:inherit">Profil Sekolah</p>' : '')
        . '<h1>' . e($t) . '</h1><p>' . e($s) . '</p>' . $ch . '</div></section>';
}

function sec_open(string $t = '', string $sub = '', string $cls = ''): string
{
    return '<section class="sec ' . e($cls) . '"><div class="w">' . ($t ? '<h2>' . e($t) . '</h2>' : '') . ($sub ? '<p class="sub">' . e($sub) . '</p>' : '');
}
function sec_close(): string { return '</div></section>'; }

/** Daftar bagian menu Profil: satu sumber untuk pilihan di navigasi, tombol di halaman Profil, dan kartu pilihan. */
const PROFIL_MENU = [['Sambutan Kepala Sekolah', 'sambutan.php'], ['Visi dan Misi', 'visi-misi.php'], ['Tenaga Pengajar', 'tenaga.php'], ['About Us', 'about.php']];
const PROFIL_CHIPS = [['Sambutan', 'sambutan.php'], ['Visi dan Misi', 'visi-misi.php'], ['Tenaga Pengajar', 'tenaga.php'], ['About Us', 'about.php']];

/**
 * Dekorasi pinggir halaman (animasi). Posisinya dibuat tetap untuk tiap tema, jadi tidak berubah setiap halaman dimuat.
 * Bentuk dan gerakan tiap tema diatur di assets/css/anim.css.
 */
function deco(string $theme): string
{
    $spec = [ // tema => [jumlah, warna, ada top%?, rentang durasi --t, ukuran --s, bentuk --r]
        'home'    => [26, ['#FFE066', '#FFB3CC', '#9CCBFF', '#A8E6C1', '#C9B8FF'], true, null, [18, 39], ['50%', '8px', '50% 0 50% 0']],
        'awan'    => [9, [], true, null, null, null],
        'bunga'   => [9, ['#FF6FA5', '#C77DFF', '#FF8FB1'], true, null, null, null],
        'malam'   => [14, ['#FFFFFF', '#FFE79A', '#C9B8FF'], true, null, null, null],
        'pelangi' => [10, [], true, null, null, null],
        'laut'    => [9, [], false, [26, 30], [14, 25], null],
        'hutan'   => [8, ['#6BBF59', '#4FA84A', '#8CCB5E', '#F08C2E'], false, [24, 28], null, null],
        'seni'    => [8, ['#FF5C8A', '#FFD43B', '#4DA3FF', '#8B5CF6'], false, [24, 30], null, null],
        'buku'    => [10, [], false, [28, 32], null, null],
        'foto'    => [13, ['#FFC8D8', '#B8DEFF', '#FFEFA0', '#A8EBDD'], true, null, null, null],
        'pesta'   => [8, ['#FF6B9D', '#4DA3FF', '#8B5CF6', '#2FBF71'], false, [22, 26], null, null],
        'pos'     => [8, ['#4DA3FF', '#FF6B6B'], false, [22, 27], null, null],
    ];
    [$n, $colors, $hasTop, $tr, $sr, $shapes] = $spec[$theme] ?? $spec['home'];
    mt_srand(crc32($theme));
    $out = '<div class="deco" aria-hidden="true">';
    for ($i = 0; $i < $n; $i++) {
        $st = ($i % 2 ? 'right' : 'left') . ':' . mt_rand(14, 90) . 'px;';
        if ($hasTop) $st .= 'top:' . round(4 + $i * (88 / max(1, $n - 1)) + mt_rand(-10, 10) / 10, 1) . '%;';
        if ($colors) $st .= '--c:' . $colors[mt_rand(0, count($colors) - 1)] . ';';
        if ($tr) { $t = mt_rand($tr[0], $tr[1]); $st .= '--t:' . $t . 's;animation-delay:-' . mt_rand(0, $t * 10) / 10 . 's;'; }
        else $st .= 'animation-delay:-' . mt_rand(0, 28) / 10 . 's;';
        if ($sr) $st .= '--s:' . mt_rand($sr[0], $sr[1]) . 'px;';
        if ($shapes) $st .= '--r:' . $shapes[mt_rand(0, count($shapes) - 1)] . ';';
        if ($theme === 'malam') $st .= 'width:' . ($w = mt_rand(13, 22)) . 'px;height:' . ($w + mt_rand(2, 8)) . 'px;';
        $out .= '<i class="d" style="' . $st . '"></i>';
    }
    return $out . '</div>';
}
