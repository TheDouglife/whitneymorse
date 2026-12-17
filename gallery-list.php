<?php
// Lists the images in a gallery folder as plain links, in the same shape as an
// Apache directory index, for the assets/js/*-gallery.js scripts. The server
// does not allow directory listings, so the scripts ask this page instead.
// Only folders under shows/gallery/ and assets/news/gallery/ can be listed.
header('Content-Type: text/html; charset=utf-8');
$path = isset($_GET['folder']) ? $_GET['folder'] : '';
if (!preg_match('#^/(shows/gallery|assets/news/gallery)/([A-Za-z0-9_-]+/)?$#', $path)) {
  http_response_code(400);
  exit;
}
$dir = realpath(__DIR__ . $path);
$allowed = array(realpath(__DIR__ . '/shows/gallery'), realpath(__DIR__ . '/assets/news/gallery'));
$ok = false;
foreach ($allowed as $root) {
  if ($root && $dir && ($dir === $root || strpos($dir, $root . DIRECTORY_SEPARATOR) === 0)) { $ok = true; }
}
if (!$ok || !is_dir($dir)) {
  http_response_code(404);
  exit;
}
$files = array();
foreach (scandir($dir) as $f) {
  if (preg_match('/\.(jpe?g|png|gif)$/', $f) && is_file($dir . '/' . $f)) { $files[] = $f; }
}
natcasesort($files);
echo "<html><body><ul>\n";
foreach ($files as $f) {
  echo '<li><a href="' . htmlspecialchars(rawurlencode($f)) . '">' . htmlspecialchars($f) . "</a></li>\n";
}
echo "</ul></body></html>\n";
