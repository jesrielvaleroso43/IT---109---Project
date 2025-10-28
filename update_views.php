<?php

$directories = [
    'resources/views/admin',
    'resources/views/front'
];

foreach ($directories as $directory) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory)
    );

    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            $content = str_replace('Input::old(', 'old(', $content);
            file_put_contents($file->getRealPath(), $content);
        }
    }
}

echo "Views updated successfully!\n"; 