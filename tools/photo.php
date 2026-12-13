<?php

/*
 * Makes the sizes the app expects from one photo (needs the PHP GD extension).
 *
 *   php tools/photo.php ~/Desktop/new.jpg kozle-house            main: .jpg, -card.jpg, -thumb.jpg
 *   php tools/photo.php ~/Desktop/old.jpg kozle-house before     kozle-house-before.jpg
 *   php tools/photo.php ~/Desktop/more.jpg kozle-house 2         kozle-house-2.jpg
 */

[$source, $slug, $variant] = [$argv[1] ?? null, $argv[2] ?? null, $argv[3] ?? null];

if (! $source || ! $slug || ! is_file($source) || ! preg_match('/^[a-z0-9-]+$/', $slug) || ($variant && ! in_array($variant, ['before', '2'], true))) {
    fwrite(STDERR, "Usage: php tools/photo.php <photo> <project-slug> [before|2]\n");
    exit(1);
}

$image = imagecreatefromstring(file_get_contents($source)) ?: exit("Not an image.\n");
$out = __DIR__.'/../public/images/projects/';

$sizes = $variant ? ["-{$variant}" => [1100, 619]] : ['' => [1100, 619], '-card' => [760, 507], '-thumb' => [300, 200]];

foreach ($sizes as $suffix => [$width, $height]) {
    // centre crop to the target shape, then scale
    $scale = max($width / imagesx($image), $height / imagesy($image));
    $cropW = (int) round($width / $scale);
    $cropH = (int) round($height / $scale);
    $target = imagecreatetruecolor($width, $height);
    imagecopyresampled($target, $image, 0, 0, intdiv(imagesx($image) - $cropW, 2), intdiv(imagesy($image) - $cropH, 2), $width, $height, $cropW, $cropH);
    imageinterlace($target, true);
    imagejpeg($target, $out.$slug.$suffix.'.jpg', 76);
    echo "public/images/projects/{$slug}{$suffix}.jpg\n";
}
