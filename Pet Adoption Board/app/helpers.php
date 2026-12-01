<?php
// Small helper functions used by the views

// A stored path or pasted link -> a usable address
function image_url($path) {
    $path = trim((string)$path);
    if ($path === "") return "";
    if (preg_match('#^(https?:)?//#i', $path))
        return $path;   // pasted link: use as is
    return BASE_URL . "/" . ltrim($path, "/");                 // local file in public/
}

// A stored link -> <img>, <video> or a YouTube player
function media_html($path, $alt = "", $class = "post-image")
{
    $url = image_url($path);
    if ($url === "") return "";

    if (preg_match('#(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m)) {
        return '<iframe class="post-video" src="https://www.youtube.com/embed/' . $m[1]
             . '" title="' . e($alt) . '" allowfullscreen loading="lazy"></iframe>';
    }
    if (preg_match('#\.(mp4|webm|ogg|mov)(\?.*)?$#i', $url)) {
        return '<video class="post-video" controls preload="metadata" src="' . e($url) . '"></video>';
    }
    return '<img class="' . e($class) . '" src="' . e($url) . '" alt="' . e($alt) . '">';
}
