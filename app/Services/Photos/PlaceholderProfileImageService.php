<?php

namespace App\Services\Photos;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PlaceholderProfileImageService
{
    public function generate(string $name, string $relativePath, bool $overwrite = false): void
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('GD extension is required to generate placeholder profile images.');
        }

        $disk = Storage::disk('public');

        if (! $overwrite && $disk->exists($relativePath)) {
            return;
        }

        $size = 900;
        $img = imagecreatetruecolor($size, $size);

        $seed = crc32(mb_strtolower($name));
        $bgA = $this->palette($seed + 11);
        $bgB = $this->palette($seed + 47);

        for ($y = 0; $y < $size; $y += 4) {
            $mix = $y / max(1, $size);
            $r = (int) round(($bgA[0] * (1 - $mix)) + ($bgB[0] * $mix));
            $g = (int) round(($bgA[1] * (1 - $mix)) + ($bgB[1] * $mix));
            $b = (int) round(($bgA[2] * (1 - $mix)) + ($bgB[2] * $mix));
            $line = imagecolorallocate($img, $r, $g, $b);
            imagefilledrectangle($img, 0, $y, $size, $y + 4, $line);
        }

        $orange = imagecolorallocate($img, 255, 140, 0);
        $white = imagecolorallocate($img, 250, 250, 250);
        $shadow = imagecolorallocatealpha($img, 0, 0, 0, 82);

        imagefilledellipse($img, 760, 140, 200, 200, $orange);
        imagefilledellipse($img, 170, 760, 260, 260, $shadow);

        $silhouette = imagecolorallocatealpha($img, 242, 242, 242, 20);
        imagefilledellipse($img, 450, 370, 260, 260, $silhouette);
        imagefilledellipse($img, 450, 705, 520, 430, $silhouette);

        $initials = $this->initials($name);
        $fontBold = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';

        if (is_file($fontBold)) {
            imagettftext($img, 180, 0, 258, 535, $white, $fontBold, $initials);
            imagettftext($img, 46, 0, 190, 820, $white, $fontBold, 'FOTO TEMPORARIA');
        } else {
            imagestring($img, 5, 300, 450, $initials, $white);
            imagestring($img, 5, 250, 780, 'FOTO TEMPORARIA', $white);
        }

        ob_start();
        imagejpeg($img, null, 92);
        $jpeg = ob_get_clean();
        imagedestroy($img);

        if (! is_string($jpeg) || $jpeg === '') {
            throw new RuntimeException('Failed to build placeholder profile image.');
        }

        $disk->put($relativePath, $jpeg);
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? 'A';
        $last = $parts[count($parts) - 1] ?? '';

        $chars = mb_substr($first, 0, 1).mb_substr($last, 0, 1);

        return mb_strtoupper($chars ?: 'AA');
    }

    private function palette(int $seed): array
    {
        $r = 30 + ($seed % 40);
        $g = 60 + (($seed >> 3) % 70);
        $b = 70 + (($seed >> 5) % 90);

        return [$r, $g, $b];
    }
}
