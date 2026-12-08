<?php
header('Content-Type: text/plain');

$python = 'C:\Users\LENOVO\AppData\Local\Programs\Python\Python312\python.exe';

echo "PHP VERSION: " . PHP_VERSION . PHP_EOL;
echo "EXEC AVAILABLE: " . (function_exists('exec') ? 'YES' : 'NO') . PHP_EOL;
echo "PYTHON EXISTS: " . (file_exists($python) ? 'YES' : 'NO') . PHP_EOL;
echo "PYTHON SCRIPT EXISTS: " . (file_exists(__DIR__ . '/remove_bg.py') ? 'YES' : 'NO') . PHP_EOL;
echo "UPLOAD FOLDER WRITABLE: " . (is_writable(__DIR__ . '/uploads/original') ? 'YES' : 'NO') . PHP_EOL;

if (function_exists('exec')) {
    $output = [];
    $code = 0;
    exec('"' . $python . '" --version 2>&1', $output, $code);
    echo "PYTHON TEST: " . implode(' ', $output) . PHP_EOL;
    echo "EXIT CODE: " . $code . PHP_EOL;
}
?>
