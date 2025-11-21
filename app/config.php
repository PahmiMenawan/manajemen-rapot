<?php
$scriptName = str_replace("/index.php", "", $_SERVER['SCRIPT_NAME']);
define("BASE_URL", $scriptName);