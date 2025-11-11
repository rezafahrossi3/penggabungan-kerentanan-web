<?php
// index.php - Portal Praktikum Keamanan Web (Dynamic)
// Pastikan file ini berada di folder portal_security/

$root = __DIR__;
$exclude = ['.', '..', 'index.php', '.git', 'node_modules', 'assets'];

// metadata opsional (judul & deskripsi per folder)
$meta = [
    'upload-vul' => ['title'=>'Upload Vulnerability','desc'=>'Praktikum keamanan untuk fitur upload file.'],
    'broken-access-control' => ['title'=>'Broken Access Control','desc'=>'Praktik perlindungan hak akses antar pengguna.'],
    'sqlinjection' => ['title'=>'SQL Injection','desc'=>'Praktik serangan SQL Injection sederhana.'],
    'xss' => ['title'=>'XSS (Cross-Site Scripting)','desc'=>'Latihan serangan XSS dan langkah-langkah mitigasinya.','entry'=>'login.php'],
];

// kumpulkan folder praktikum
$items = [];
foreach (scandir($root) as $entry) {
    if (in_array($entry, $exclude)) continue;
    if (is_dir($root . DIRECTORY_SEPARATOR . $entry)) $items[] = $entry;
}
sort($items, SORT_NATURAL | SORT_FLAG_CASE);

function build_href($folder, $meta_item = []) {
    if (!empty($meta_item['entry'])) return htmlspecialchars($folder . '/' . ltrim($meta_item['entry'],'/'));
    return htmlspecialchars($folder . '/');
}
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>penggabungan kerentanan web</title>

  <!-- panggil CSS eksternal -->
  <link rel="stylesheet" href="assets/style.css?v=<?php echo filemtime(__DIR__.'/assets/style.css'); ?>">

</head>
<body>

  <header class="header">
    <h1>pengujian kerentanan web</h1>
    <p class="subheader">pengujian kerentanan web.</p>
    <p class="subheader">Muhammad Reza Fahrossi ( C2C023136 ).</p>
  </header>

  <main class="main-container">
    <?php if(count($items) === 0): ?>
      <div class="notice">Tidak ada folder praktikum ditemukan.</div>
    <?php endif; ?>

    <?php foreach($items as $folder):
        $defaultTitle = ucwords(str_replace(['-','_'],' ',$folder));
        $title = $meta[$folder]['title'] ?? $defaultTitle;
        $desc  = $meta[$folder]['desc']  ?? 'Buka praktikum ' . $title . '.';
        $href  = build_href($folder, $meta[$folder] ?? []);
    ?>
      <article class="card">
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($desc) ?></p>
        <a class="btn" href="<?= $href ?>">Buka Praktikum</a>
      </article>
    <?php endforeach; ?>
  </main>

  <footer class="site-footer">
    &copy; <?= date('Y') ?> pengujian kerentanan web
  </footer>

</body>
</html>
