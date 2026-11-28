<?php

namespace App\Http\Controllers;

class ForgeMedia
{
    public function __invoke(string $file)
    {
        $types = ['css'=>'text/css', 'png'=>'image/png', 'jpg'=>'image/jpeg', 'jpeg'=>'image/jpeg',
            'gif'=>'image/gif', 'webp'=>'image/webp', 'avif'=>'image/avif', 'ico'=>'image/x-icon',
            'woff'=>'font/woff', 'woff2'=>'font/woff2', 'ttf'=>'font/ttf', 'svg'=>'image/svg+xml'];
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        abort_unless(isset($types[$ext]) && preg_match('/^[a-f0-9]{64}\.[a-z0-9]+$/D', $file), 404);
        $path = storage_path('app/forge-media/'.$file);
        abort_unless(is_file($path), 404);
        return response()->file($path, [
            'Content-Type'=>$types[$ext], 'Cache-Control'=>'public, max-age=31536000, immutable',
            'X-Content-Type-Options'=>'nosniff', 'Content-Security-Policy'=>"sandbox; default-src 'none'; style-src 'unsafe-inline'",
            'Referrer-Policy'=>'no-referrer', 'Access-Control-Allow-Origin'=>'*',
        ]);
    }
}
