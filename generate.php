<?php
// Must suppress all PHP warnings/notices before ANY output so JSON stays clean
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

if (!extension_loaded('gd')) {
    echo json_encode(['error' => 'PHP GD extension not loaded. Enable extension=gd in php.ini']); exit;
}
if (!function_exists('imagettftext')) {
    echo json_encode(['error' => 'FreeType not available. Recompile PHP with --with-freetype']); exit;
}

// ── Helpers ──────────────────────────────────────────────────────────────────

function loadUpload($file) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) return null;
    $data = @file_get_contents($file['tmp_name']);
    if (!$data) return null;
    $img = @imagecreatefromstring($data);
    return $img ?: null;
}

function cropFill($src, $w, $h) {
    $sw = imagesx($src); $sh = imagesy($src);
    $scale = max($w / $sw, $h / $sh);
    $cw = (int)($w / $scale); $ch = (int)($h / $scale);
    $cx = (int)(($sw - $cw) / 2); $cy = (int)(($sh - $ch) / 2);
    $dst = imagecreatetruecolor($w, $h);
    imagecopyresampled($dst, $src, 0, 0, $cx, $cy, $w, $h, $cw, $ch);
    return $dst;
}

function roundCorners($src, $r) {
    if ($r <= 0) return $src;
    $w = imagesx($src); $h = imagesy($src);
    $out = imagecreatetruecolor($w, $h);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    $trans = imagecolorallocatealpha($out, 0, 0, 0, 127);
    imagefill($out, 0, 0, $trans);
    imagecopy($out, $src, 0, 0, 0, 0, $w, $h);
    // knock out 4 corners
    $corners = [[0,0,$r,$r,$r,$r], [$w-$r,0,$w,$r,$w-$r,$r],
                [0,$h-$r,$r,$h,$r,$h-$r], [$w-$r,$h-$r,$w,$h,$w-$r,$h-$r]];
    foreach ($corners as [$x1,$y1,$x2,$y2,$cx,$cy]) {
        for ($x=$x1; $x<$x2; $x++) for ($y=$y1; $y<$y2; $y++) {
            if (hypot($x-$cx, $y-$cy) > $r)
                imagesetpixel($out, $x, $y, $trans);
        }
    }
    return $out;
}

function font($local, $fallback) {
    // Normalize to forward slashes so FreeType works on Windows and Linux
    $d = rtrim(str_replace(DIRECTORY_SEPARATOR, '/', realpath(__DIR__)), '/') . '/fonts/';
    $path = $d . $local;
    if (file_exists($path)) return $path;
    // Windows fallback fonts
    foreach (['C:/Windows/Fonts/' . $fallback, 'C:/Windows/Fonts/arial.ttf'] as $p)
        if (file_exists($p)) return $p;
    return null;
}

function col($img, $rgb)  { return imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]); }
function cola($img, $c)   { return imagecolorallocatealpha($img, $c[0], $c[1], $c[2], $c[3]); }

function ttfBox($size, $f, $text) {
    $b = imagettfbbox($size, 0, $f, $text);
    return ['w' => abs($b[2]-$b[0]), 'h' => abs($b[5]-$b[3])];
}

// Draw text centered horizontally, with optional "bold" double-render
function ttfCentered($img, $size, $text, $f, $clr, $y, $bold = false) {
    if (!$f || $text === '') return 0;
    $b = ttfBox($size, $f, $text);
    $x = (int)((imagesx($img) - $b['w']) / 2);
    $ty = (int)($y + $b['h']);
    if ($bold) {
        imagettftext($img, $size, 0, $x+1, $ty, $clr, $f, $text);
        imagettftext($img, $size, 0, $x,   $ty+1, $clr, $f, $text);
    }
    imagettftext($img, $size, 0, $x, $ty, $clr, $f, $text);
    return $b['h'];
}

function drawLabel($img, $text, $lx, $ly, $size, $f, $textClr, $bgClr = null) {
    if (!$f || $text === '') return;
    $b = ttfBox($size, $f, $text);
    $px = 12; $py = 8;
    if ($bgClr !== null) {
        $old = imagealphablending($img, true);
        imagefilledrectangle($img, $lx-$px, $ly-$b['h']-$py, $lx+$b['w']+$px, $ly+$py, $bgClr);
    }
    imagettftext($img, $size, 0, $lx, $ly, $textClr, $f, $text);
}

// ── Templates ─────────────────────────────────────────────────────────────────

$T = [
    1 => [
        'name'    => 'Classic Elegance',
        'bg'      => [255,255,255],
        'tClr'    => [139,65,35],   'tSz' => 68,  'tBold' => true,
        'sClr'    => [110,70,60],   'sSz' => 50,
        'stClr'   => [130,75,60],   'stSz'=> 34,
        'lClr'    => [255,255,255], 'lSz' => 30,
        'lBg'     => [0,0,0,75],
        'radius'  => 22,
        'divider' => false,
        'tF'  => ['Lora-Bold.ttf', 'georgiab.ttf'],
        'sF'  => ['GreatVibes-Regular.ttf',   'segoesc.ttf'],
        'stF' => ['Montserrat-Regular.ttf',   'calibri.ttf'],
        'lF'  => ['Montserrat-Bold.ttf',       'calibrib.ttf'],
    ],
    2 => [
        'name'    => 'Dark Luxury',
        'bg'      => [14,14,14],
        'tClr'    => [201,169,110], 'tSz' => 65, 'tBold' => true,
        'sClr'    => [201,169,110], 'sSz' => 48,
        'stClr'   => [180,148,95],  'stSz'=> 32,
        'lClr'    => [201,169,110], 'lSz' => 30,
        'lBg'     => null,
        'radius'  => 6,
        'divider' => true, 'divClr' => [201,169,110],
        'tF'  => ['Lora-Bold.ttf', 'georgiab.ttf'],
        'sF'  => ['GreatVibes-Regular.ttf',   'segoesc.ttf'],
        'stF' => ['Montserrat-Regular.ttf',   'calibri.ttf'],
        'lF'  => ['Montserrat-Bold.ttf',       'calibrib.ttf'],
    ],
    3 => [
        'name'    => 'Soft Rose',
        'bg'      => [253,243,243],
        'tClr'    => [176,88,98],   'tSz' => 65, 'tBold' => true,
        'sClr'    => [148,98,108],  'sSz' => 48,
        'stClr'   => [148,98,108],  'stSz'=> 32,
        'lClr'    => [255,255,255], 'lSz' => 29,
        'lBg'     => [176,88,98,85],
        'radius'  => 28,
        'divider' => false,
        'tF'  => ['Lora-Bold.ttf', 'georgiab.ttf'],
        'sF'  => ['GreatVibes-Regular.ttf',   'segoesc.ttf'],
        'stF' => ['Montserrat-Regular.ttf',   'georgiai.ttf'],
        'lF'  => ['Montserrat-Bold.ttf',       'calibrib.ttf'],
    ],
    4 => [
        'name'    => 'Modern Minimal',
        'bg'      => [247,247,247],
        'tClr'    => [18,18,18],    'tSz' => 62, 'tBold' => false,
        'sClr'    => [80,80,80],    'sSz' => 40,
        'stClr'   => [100,100,100], 'stSz'=> 30,
        'lClr'    => [18,18,18],    'lSz' => 28,
        'lBg'     => [247,247,247,50],
        'radius'  => 4,
        'divider' => false,
        'tF'  => ['Montserrat-Bold.ttf',     'arialbd.ttf'],
        'sF'  => ['Montserrat-Regular.ttf',  'calibri.ttf'],
        'stF' => ['Montserrat-Regular.ttf',  'calibri.ttf'],
        'lF'  => ['Montserrat-Bold.ttf',      'arialbd.ttf'],
    ],
    5 => [
        'name'    => 'Bold Contrast',
        'bg'      => [10,18,32],
        'tClr'    => [255,255,255], 'tSz' => 68, 'tBold' => false,
        'sClr'    => [75,218,196],  'sSz' => 46,
        'stClr'   => [75,218,196],  'stSz'=> 32,
        'lClr'    => [75,218,196],  'lSz' => 30,
        'lBg'     => null,
        'radius'  => 0,
        'divider' => false,
        'tF'  => ['Montserrat-Bold.ttf',    'arialbd.ttf'],
        'sF'  => ['GreatVibes-Regular.ttf', 'segoesc.ttf'],
        'stF' => ['Montserrat-Regular.ttf', 'calibri.ttf'],
        'lF'  => ['Montserrat-Bold.ttf',     'arialbd.ttf'],
    ],
];

// ── Parse request ─────────────────────────────────────────────────────────────

$action = $_POST['action'] ?? 'preview';
$tn     = max(1, min(5, (int)($_POST['template'] ?? 1)));
$angle  = in_array($_POST['angle'] ?? 'front', ['front','side']) ? $_POST['angle'] : 'front';
$title  = trim($_POST['title']        ?? 'Lips Filler');
$name   = trim($_POST['name']         ?? '');
$sub    = trim($_POST['subtitle']     ?? '');
$blbl   = trim($_POST['before_label'] ?? 'Before');
$albl   = trim($_POST['after_label']  ?? 'After');

$t = $T[$tn];

$beforeImg = loadUpload($_FILES['before'] ?? null);
$afterImg  = loadUpload($_FILES['after']  ?? null);

if (!$beforeImg || !$afterImg) {
    echo json_encode(['error' => 'Please upload both Before and After images.']); exit;
}

$titleFont  = font($t['tF'][0],  $t['tF'][1]);
$scriptFont = font($t['sF'][0],  $t['sF'][1]);
$subFont    = font($t['stF'][0], $t['stF'][1]);
$labelFont  = font($t['lF'][0],  $t['lF'][1]);

if (!$titleFont) {
    echo json_encode(['error' => 'Font files not found. Check fonts/ folder.']); exit;
}

// ── Canvas setup ──────────────────────────────────────────────────────────────

$CW = 1080;
$CH = ($angle === 'front') ? 1350 : 1080;
$PAD = 40;

$canvas = imagecreatetruecolor($CW, $CH);
imageantialias($canvas, true);
imagefill($canvas, 0, 0, col($canvas, $t['bg']));

// ── Header ────────────────────────────────────────────────────────────────────

$y = 52;

// Title
$tClr = col($canvas, $t['tClr']);
$th = ttfCentered($canvas, $t['tSz'], $title, $titleFont, $tClr, $y, $t['tBold']);
$y += $th + 30;

// Script name
if ($name !== '' && $scriptFont) {
    $sClr = col($canvas, $t['sClr']);
    $sh = ttfCentered($canvas, $t['sSz'], $name, $scriptFont, $sClr, $y);
    $y += $sh + 18;
}

// Subtitle (side only, or always if filled)
if ($sub !== '' && $subFont) {
    $stClr = col($canvas, $t['stClr']);
    $sth = ttfCentered($canvas, $t['stSz'], $sub, $subFont, $stClr, $y);
    $y += $sth + 14;
}

// Divider
if ($t['divider'] && isset($t['divClr'])) {
    $dclr = col($canvas, $t['divClr']);
    imageline($canvas, $PAD*2, (int)$y+6, $CW-$PAD*2, (int)$y+6, $dclr);
    $y += 22;
}

$imgY = (int)($y + 22);

// ── Images ────────────────────────────────────────────────────────────────────

function placeImage($canvas, $img, $x, $y, $w, $h, $r) {
    $fit = cropFill($img, $w, $h);
    if ($r > 0) {
        $fit = roundCorners($fit, $r);
        imagealphablending($canvas, true);
    }
    imagecopy($canvas, $fit, $x, $y, 0, 0, $w, $h);
    imagedestroy($fit);
}

function placeLabel($canvas, $text, $lx, $ly, $imgH, $imgY, $t, $labelFont) {
    if ($text === '' || !$labelFont) return;
    $lBgClr = isset($t['lBg']) && $t['lBg'] !== null ? cola($canvas, $t['lBg']) : null;
    $lTxtClr = col($canvas, $t['lClr']);
    $b = ttfBox($t['lSz'], $labelFont, $text);
    $px = 12; $py = 8;
    $baseY = $imgY + $imgH - 20;
    if ($lBgClr !== null) {
        imagealphablending($canvas, true);
        imagefilledrectangle($canvas, $lx-$px, $baseY-$b['h']-$py, $lx+$b['w']+$px, $baseY+$py, $lBgClr);
    }
    imagettftext($canvas, $t['lSz'], 0, $lx, $baseY, $lTxtClr, $labelFont, $text);
}

if ($angle === 'front') {
    $gap  = 16;
    $imgW = $CW - $PAD * 2;
    $imgH = (int)(($CH - $imgY - $gap - $PAD) / 2);

    placeImage($canvas, $beforeImg, $PAD, $imgY, $imgW, $imgH, $t['radius']);
    placeLabel($canvas, $blbl, $PAD + 18, $imgY, $imgH, $imgY, $t, $labelFont);

    $aY = $imgY + $imgH + $gap;
    placeImage($canvas, $afterImg, $PAD, $aY, $imgW, $imgH, $t['radius']);
    placeLabel($canvas, $albl, $PAD + 18, $aY, $imgH, $aY, $t, $labelFont);

} else { // side
    $gap  = 16;
    $imgW = (int)(($CW - $PAD*2 - $gap) / 2);
    $imgH = $CH - $imgY - $PAD;

    placeImage($canvas, $beforeImg, $PAD, $imgY, $imgW, $imgH, $t['radius']);
    placeLabel($canvas, $blbl, $PAD + 16, $imgY, $imgH, $imgY, $t, $labelFont);

    $aX = $PAD + $imgW + $gap;
    placeImage($canvas, $afterImg, $aX, $imgY, $imgW, $imgH, $t['radius']);
    placeLabel($canvas, $albl, $aX + 16, $imgY, $imgH, $imgY, $t, $labelFont);
}

imagedestroy($beforeImg);
imagedestroy($afterImg);

// ── Output ────────────────────────────────────────────────────────────────────

if ($action === 'save') {
    $dir = __DIR__ . '/output/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $fn = 'collage_' . date('Ymd_His') . '_t' . $tn . '.jpg';
    imagejpeg($canvas, $dir . $fn, 95);
    imagedestroy($canvas);
    // Save record to database
    try {
        getDB()->prepare('INSERT INTO generations (filename,template,angle,title,name,subtitle,before_label,after_label) VALUES (?,?,?,?,?,?,?,?)')
               ->execute([$fn, $tn, $angle, $title, $name, $sub, $blbl, $albl]);
    } catch (Exception $e) { /* non-fatal */ }
    echo json_encode(['success' => true, 'url' => 'output/' . $fn, 'filename' => $fn]);
} else {
    ob_start();
    imagejpeg($canvas, null, 88);
    $data = ob_get_clean();
    imagedestroy($canvas);
    echo json_encode(['success' => true, 'image' => 'data:image/jpeg;base64,' . base64_encode($data)]);
}
