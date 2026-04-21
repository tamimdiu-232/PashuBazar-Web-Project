<?php
// assets/images/placeholder.php
// Generates a simple SVG placeholder image for animals without photos
header('Content-Type: image/svg+xml');
?>
<svg width="400" height="300" xmlns="http://www.w3.org/2000/svg">
  <rect width="400" height="300" fill="#e8f5ee"/>
  <text x="200" y="130" font-size="72" text-anchor="middle" font-family="serif">🐄</text>
  <text x="200" y="185" font-size="18" text-anchor="middle" fill="#1a6e3c" font-family="sans-serif" font-weight="bold">PashuBazar</text>
  <text x="200" y="210" font-size="13" text-anchor="middle" fill="#6c757d" font-family="sans-serif">No image uploaded</text>
</svg>
