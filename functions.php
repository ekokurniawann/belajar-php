<?php

declare(strict_types=1);

function changeName(string $name): string
{
    $name = "John";

    return $name;
}

$name = "Roger";

echo $name, PHP_EOL;
echo changeName($name), PHP_EOL;
echo $name, PHP_EOL;
