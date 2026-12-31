<?php

$name = trim($argv[1] ?? "AWP");

if ($name === "") {
    $name = "AWP";
}

echo "Hello, {$name}!\n";
