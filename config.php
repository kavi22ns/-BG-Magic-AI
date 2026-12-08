<?php
$python = 'C:\Users\LENOVO\AppData\Local\Programs\Python\Python312\python.exe';

$originalDir = __DIR__ . '/uploads/original/';
$removedDir  = __DIR__ . '/uploads/removed/';

foreach ([$originalDir, $removedDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}
?>
