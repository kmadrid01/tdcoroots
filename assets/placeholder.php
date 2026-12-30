<?php
/**
 * Generates an elegant on-brand SVG placeholder image for products
 * that don't yet have an uploaded photo.
 */
header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=604800');

$text = isset($_GET['text']) ? substr(trim($_GET['text']), 0, 40) : 'Tdcoroots';
$seed = isset($_GET['seed']) ? (int)$_GET['seed'] : 0;
$w = isset($_GET['w']) ? max(100, min(1600, (int)$_GET['w'])) : 800;
$h = isset($_GET['h']) ? max(100, min(1600, (int)$_GET['h'])) : 800;

$palettes = [
    ['#E8F0E2', '#9CBC97', '#0C4A33'],
    ['#E4EDDA', '#A8C69D', '#146B4C'],
    ['#EDF3E5', '#BBD4B0', '#2E5540'],
    ['#E6EEDF', '#95B694', '#3D6B4E'],
    ['#EFF4E9', '#C2D8B7', '#5A7A5E'],
    ['#E9F0E4', '#B0CDA8', '#8F6E27'],
];
$p = $palettes[$seed % count($palettes)];

function esc($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$initial = esc(mb_strtoupper(mb_substr($text, 0, 1)));
$label = esc($text);
$fontBig = round($w * 0.14);
$fontMed = round($w * 0.032);
$fontSmall = round($w * 0.022);

echo <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$w}" height="{$h}" viewBox="0 0 {$w} {$h}">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$p[0]}"/>
      <stop offset="100%" stop-color="{$p[1]}"/>
    </linearGradient>
  </defs>
  <rect width="100%" height="100%" fill="url(#bg)"/>
  <circle cx="{$w}" cy="0" r="{$w}" fill="{$p[2]}" opacity="0.05"/>
  <g transform="translate(0,0)">
    <circle cx="50%" cy="42%" r="18%" fill="#ffffff" opacity="0.35"/>
    <text x="50%" y="46%" font-family="Georgia, 'Times New Roman', serif" font-size="{$fontBig}" fill="{$p[2]}" text-anchor="middle" dominant-baseline="middle" font-weight="600">{$initial}</text>
  </g>
  <text x="50%" y="88%" font-family="Helvetica, Arial, sans-serif" font-size="{$fontMed}" letter-spacing="2" fill="{$p[2]}" text-anchor="middle" opacity="0.85">{$label}</text>
  <text x="50%" y="93%" font-family="Helvetica, Arial, sans-serif" font-size="{$fontSmall}" letter-spacing="3" fill="{$p[2]}" text-anchor="middle" opacity="0.55">TDCOROOTS</text>
</svg>
SVG;
