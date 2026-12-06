<?php

if (! getenv('VERCEL')) {
    putenv('VERCEL=1');
    $_ENV['VERCEL']    = '1';
    $_SERVER['VERCEL'] = '1';
}

foreach (['cache', 'logs', 'session', 'uploads', 'debugbar'] as $dir) {
    $path = '/tmp/writable/' . $dir;
    if (! is_dir($path)) {
        mkdir($path, 0777, true);
    }
}

$sourceDb = dirname(__DIR__) . '/app/Database/elstore.sqlite';
$targetDb = '/tmp/elstore.sqlite';
if (is_file($sourceDb) && ! is_file($targetDb)) {
    copy($sourceDb, $targetDb);
}

require dirname(__DIR__) . '/public/index.php';
