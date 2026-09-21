<?php
$posts = json_decode(file_get_contents(__DIR__ . '/includes/blog-posts.json'), true);
$slug = $_GET['yazi'] ?? '';
$post = null;
foreach ($posts as $candidate) {
    if ($candidate['slug'] === $slug) { $post = $candidate; break; }
}
$isBlog = true;
if (!$post) { http_response_code(404); }
$pageTitle = $post ? $post['title'] . ' — Açıkhavada' : 'Yazı bulunamadı — Açıkhavada';
$pageDescription = $post ? $post['summary'] : 'Aradığınız yazı bulunamadı.';
include __DIR__ . '/includes/header.php';
if ($post) {
    include __DIR__ . '/includes/blog-articles/' . $post['slug'] . '.html';
} else {
    echo '<main id="main" class="blog-article"><h1>Yazı bulunamadı.</h1><a class="blog-read" href="blog.php">Tüm yazılara dön ↗</a></main>';
}
include __DIR__ . '/includes/footer.php';
