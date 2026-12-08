<?php
echo "PHP INI: " . php_ini_loaded_file() . "<br>";
echo "CURL: ";
var_dump(function_exists('curl_init'));
?>
