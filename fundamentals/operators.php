<?php

declare(strict_types=1);

$a = 10;
$b = 3;

echo $a + $b, PHP_EOL;
echo $a - $b, PHP_EOL;
echo $a * $b, PHP_EOL;
echo $a / $b, PHP_EOL;
echo $a % $b, PHP_EOL;

echo PHP_EOL;

echo $a > $b, PHP_EOL;
echo $a < $b, PHP_EOL;
echo $a >= $b, PHP_EOL;
echo $a <= $b, PHP_EOL;
echo $a == $b, PHP_EOL;
echo $a === $b, PHP_EOL;

echo PHP_EOL;

echo true && false, PHP_EOL;
echo true || false, PHP_EOL;
echo !true, PHP_EOL;

echo PHP_EOL;

echo "Hello" . " PHP". PHP_EOL;

echo PHP_EOL;

echo gettype($a + $b), PHP_EOL;
echo gettype($a / $b), PHP_EOL;
echo gettype($a > $b), PHP_EOL;
echo gettype("Hello" . " PHP"), PHP_EOL;
