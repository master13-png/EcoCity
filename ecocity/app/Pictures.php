<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Pictures
{
    public static function store($file)
    {
        $key = Str::uuid()->toString();
        $src = imagecreatefromstring($file->get());
        $width = min(imagesx($src), imagesy($src) * 16 / 9);
        $height = $width * 9 / 16;
        $x = (int) ((imagesx($src) - $width) / 2);
        $y = (int) ((imagesy($src) - $height) / 2);
        foreach ([400, 1200] as $size) {
            $h = (int) ($size * 9 / 16);
            $out = imagecreatetruecolor($size, $h);
            imagecopyresampled($out, $src, 0, 0, $x, $y, $size, $h, (int) $width, (int) $height);
            ob_start();
            imagewebp($out, null, 87);
            $bytes = ob_get_clean();
            abort_unless(Storage::disk('public')->put("$key-$size.webp", $bytes), 500);
        }

        return $key;
    }

    public static function remove($key)
    {
        if ($key) {
            DB::afterCommit(fn () => Storage::disk('public')->delete(["$key-400.webp", "$key-1200.webp"]));
        }
    }
}
