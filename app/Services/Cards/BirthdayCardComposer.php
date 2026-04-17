<?php

namespace App\Services\Cards;

use RuntimeException;

class BirthdayCardComposer
{
    private const CANVAS_SIZE = 1080;

    public function compose(string $backgroundBinary, string $photoAbsolutePath, string $logoAbsolutePath, string $name, string $message): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('GD extension is required to compose birthday cards.');
        }

        $background = imagecreatefromstring($backgroundBinary);

        if ($background === false) {
            throw new RuntimeException('Invalid background image data from OpenAI.');
        }

        $canvas = imagecreatetruecolor(self::CANVAS_SIZE, self::CANVAS_SIZE);
        imagealphablending($canvas, true);

        $this->drawBackgroundCover($canvas, $background);
        imagedestroy($background);

        $this->drawOverlays($canvas);
        $this->drawMainText($canvas, $name, $message);
        $this->drawPhoto($canvas, $photoAbsolutePath);
        $this->drawLogoBadge($canvas, $logoAbsolutePath);

        ob_start();
        imagejpeg($canvas, null, 92);
        $jpeg = ob_get_clean();

        imagedestroy($canvas);

        if (! is_string($jpeg) || $jpeg === '') {
            throw new RuntimeException('Failed to encode generated card as JPEG.');
        }

        return $jpeg;
    }

    private function drawBackgroundCover($canvas, $source): void
    {
        $dstW = imagesx($canvas);
        $dstH = imagesy($canvas);
        $srcW = imagesx($source);
        $srcH = imagesy($source);

        $scale = max($dstW / max(1, $srcW), $dstH / max(1, $srcH));
        $newW = (int) round($srcW * $scale);
        $newH = (int) round($srcH * $scale);
        $dstX = (int) floor(($dstW - $newW) / 2);
        $dstY = (int) floor(($dstH - $newH) / 2);

        imagecopyresampled($canvas, $source, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);
    }

    private function drawOverlays($canvas): void
    {
        $w = imagesx($canvas);
        $h = imagesy($canvas);

        for ($x = 0; $x <= (int) ($w * 0.64); $x += 6) {
            $alpha = (int) min(102, 30 + ($x / max(1, $w * 0.64)) * 72);
            $shade = imagecolorallocatealpha($canvas, 6, 6, 6, $alpha);
            imagefilledrectangle($canvas, $x, 0, $x + 6, $h, $shade);
        }

        for ($y = (int) ($h * 0.7); $y < $h; $y += 6) {
            $alpha = (int) min(94, 38 + (($y - ($h * 0.7)) / max(1, $h * 0.3)) * 56);
            $shade = imagecolorallocatealpha($canvas, 8, 8, 8, $alpha);
            imagefilledrectangle($canvas, 0, $y, $w, $y + 6, $shade);
        }

        $panel = imagecolorallocatealpha($canvas, 10, 10, 10, 68);
        imagefilledrectangle($canvas, 44, 44, 618, 804, $panel);

        $orange = imagecolorallocate($canvas, 255, 125, 0);
        $orangeSoft = imagecolorallocate($canvas, 255, 165, 55);

        imagefilledellipse($canvas, 1038, 86, 122, 122, $orange);
        imagefilledellipse($canvas, 1012, 112, 48, 48, $orangeSoft);

        imagefilledellipse($canvas, 1018, 998, 178, 178, $orange);
        imagefilledellipse($canvas, 988, 965, 58, 58, $orangeSoft);

        imagesetthickness($canvas, 5);
        imageline($canvas, 70, 255, 575, 255, $orange);
        imageline($canvas, 70, 257, 575, 257, $orangeSoft);
    }

    private function drawMainText($canvas, string $name, string $message): void
    {
        $white = imagecolorallocate($canvas, 252, 252, 252);
        $orange = imagecolorallocate($canvas, 255, 136, 0);
        $shadow = imagecolorallocatealpha($canvas, 0, 0, 0, 44);

        $this->drawText($canvas, 'HOJE E', 62, 78, 124, $shadow, true);
        $this->drawText($canvas, 'HOJE E', 62, 74, 120, $white, true);
        $this->drawText($canvas, 'SEU DIA!', 78, 78, 222, $shadow, true);
        $this->drawText($canvas, 'SEU DIA!', 78, 74, 218, $orange, true);
        $this->drawText($canvas, mb_strtoupper($this->sanitizeText($name)), 40, 74, 304, $white, true);

        $messageFont = 38;
        $maxWidth = 500;
        $maxLines = 6;
        $lines = $this->wrapTextByWidth($message, $messageFont, $maxWidth, false);

        while (count($lines) > $maxLines && $messageFont > 25) {
            $messageFont -= 2;
            $lines = $this->wrapTextByWidth($message, $messageFont, $maxWidth, false);
        }

        $lines = array_slice($lines, 0, $maxLines);
        $y = 382;

        foreach ($lines as $line) {
            $this->drawText($canvas, $line, $messageFont, 78, $y + 2, $shadow, false);
            $this->drawText($canvas, $line, $messageFont, 74, $y, $white, false);
            $y += (int) ($messageFont + 13);
        }

        $this->drawText($canvas, 'Pedale, celebre e contagie alegria!', 29, 74, 748, $orange, false);
        $this->drawText($canvas, 'Feliz Aniversario!', 58, 74, 902, $white, true);
    }

    private function drawPhoto($canvas, string $photoAbsolutePath): void
    {
        if (! is_file($photoAbsolutePath)) {
            throw new RuntimeException('Birthday person photo not found at: '.$photoAbsolutePath);
        }

        $photo = $this->createImageFromPath($photoAbsolutePath);

        $diameter = 316;
        $centerX = 760;
        $centerY = 615;

        $shadow = imagecolorallocatealpha($canvas, 0, 0, 0, 68);
        imagefilledellipse($canvas, $centerX + 14, $centerY + 18, $diameter + 60, $diameter + 60, $shadow);

        $orange = imagecolorallocate($canvas, 255, 130, 0);
        $dark = imagecolorallocate($canvas, 14, 14, 14);
        $white = imagecolorallocate($canvas, 247, 247, 247);

        imagefilledellipse($canvas, $centerX, $centerY, $diameter + 52, $diameter + 52, $orange);
        imagefilledellipse($canvas, $centerX, $centerY, $diameter + 34, $diameter + 34, $dark);
        imagefilledellipse($canvas, $centerX, $centerY, $diameter + 16, $diameter + 16, $white);

        $thumb = imagecreatetruecolor($diameter, $diameter);
        imagecopyresampled($thumb, $photo, 0, 0, 0, 0, $diameter, $diameter, imagesx($photo), imagesy($photo));
        imagedestroy($photo);

        $radius = (int) floor($diameter / 2);
        $startX = $centerX - $radius;
        $startY = $centerY - $radius;

        for ($y = 0; $y < $diameter; $y++) {
            for ($x = 0; $x < $diameter; $x++) {
                $dx = $x - $radius;
                $dy = $y - $radius;

                if (($dx * $dx) + ($dy * $dy) <= ($radius * $radius)) {
                    imagesetpixel($canvas, $startX + $x, $startY + $y, imagecolorat($thumb, $x, $y));
                }
            }
        }

        imagedestroy($thumb);
    }

    private function drawLogoBadge($canvas, string $logoAbsolutePath): void
    {
        if (! is_file($logoAbsolutePath)) {
            throw new RuntimeException('Group logo not found at: '.$logoAbsolutePath);
        }

        $logo = $this->createImageFromPath($logoAbsolutePath);

        $cx = 206;
        $cy = 948;
        $d = 204;

        $shadow = imagecolorallocatealpha($canvas, 0, 0, 0, 72);
        $orange = imagecolorallocate($canvas, 255, 132, 0);
        $dark = imagecolorallocate($canvas, 14, 14, 14);
        $cream = imagecolorallocate($canvas, 245, 242, 232);

        imagefilledellipse($canvas, $cx + 10, $cy + 12, $d + 34, $d + 34, $shadow);
        imagefilledellipse($canvas, $cx, $cy, $d + 30, $d + 30, $orange);
        imagefilledellipse($canvas, $cx, $cy, $d + 16, $d + 16, $dark);
        imagefilledellipse($canvas, $cx, $cy, $d, $d, $cream);

        $logoBox = $d - 22;
        $fit = $this->fitContain(imagesx($logo), imagesy($logo), $logoBox, $logoBox);
        $dstX = $cx - (int) floor($fit['w'] / 2);
        $dstY = $cy - (int) floor($fit['h'] / 2);

        imagecopyresampled($canvas, $logo, $dstX, $dstY, 0, 0, $fit['w'], $fit['h'], imagesx($logo), imagesy($logo));

        imagedestroy($logo);
    }

    private function fitContain(int $srcW, int $srcH, int $maxW, int $maxH): array
    {
        $scale = min($maxW / max(1, $srcW), $maxH / max(1, $srcH));

        return [
            'w' => (int) max(1, floor($srcW * $scale)),
            'h' => (int) max(1, floor($srcH * $scale)),
        ];
    }

    private function wrapTextByWidth(string $text, int $fontSize, int $maxWidth, bool $bold): array
    {
        $clean = trim((string) preg_replace('/\s+/', ' ', $this->sanitizeText($text)));

        if ($clean === '') {
            return ['Que este novo ciclo seja cheio de pedal e amizade.'];
        }

        $words = preg_split('/\s+/', $clean) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = $line === '' ? $word : $line.' '.$word;

            if ($this->measureTextWidth($candidate, $fontSize, $bold) <= $maxWidth) {
                $line = $candidate;
                continue;
            }

            if ($line !== '') {
                $lines[] = $line;
            }

            $line = $word;
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines;
    }

    private function measureTextWidth(string $text, int $fontSize, bool $bold): int
    {
        $fontFile = $this->fontFile($bold);

        if (is_file($fontFile)) {
            $box = imagettfbbox($fontSize, 0, $fontFile, $text);

            if (is_array($box)) {
                return (int) abs($box[2] - $box[0]);
            }
        }

        return (int) (strlen($text) * ($fontSize * 0.52));
    }

    private function drawText($canvas, string $text, int $size, int $x, int $y, int $color, bool $bold): void
    {
        $fontFile = $this->fontFile($bold);

        if (is_file($fontFile)) {
            imagettftext($canvas, $size, 0, $x, $y, $color, $fontFile, $this->sanitizeText($text));

            return;
        }

        imagestring($canvas, 5, $x, max(0, $y - 24), $this->sanitizeText($text), $color);
    }

    private function fontFile(bool $bold): string
    {
        return $bold
            ? '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'
            : '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
    }

    private function createImageFromPath(string $path)
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $image = match ($ext) {
            'jpg', 'jpeg' => imagecreatefromjpeg($path),
            'png' => imagecreatefrompng($path),
            'webp' => imagecreatefromwebp($path),
            default => throw new RuntimeException('Unsupported image extension: '.$ext),
        };

        if ($image === false) {
            throw new RuntimeException('Failed to read image from: '.$path);
        }

        return $image;
    }

    private function sanitizeText(string $text): string
    {
        return iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    }
}
