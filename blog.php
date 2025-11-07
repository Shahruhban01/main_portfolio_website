<?php
require_once 'classes/Blog.php';

$path = trim($_SERVER['REQUEST_URI'], '/');
$parts = explode('/', $path);

// Remove 'blog' from path
if ($parts[0] === 'blog') {
    array_shift($parts);
}

// If no slug, show index
if (empty($parts[0]) || $parts[0] === '') {
    include 'blog/index.php';
    exit;
}

// Get the slug
$slug = $parts[0];

// Show single post
$_GET['slug'] = $slug;
include 'blog/post.php';
