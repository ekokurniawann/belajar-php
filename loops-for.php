<?php


declare(strict_types=1);

/*
1. Run initialization once.
2. Evaluate expression.
3. If true, execute the block.
4. Run update.
5. Evaluate the expression again.
6. Stop when the expression becomes false.
 */

for ($count = 1; $count <= 5; $count++) {
    echo $count, PHP_EOL;
}

echo "Finished", PHP_EOL;

echo PHP_EOL;

$user = [
  "Roger",
  "Cicy",
  "Fany"
];

for ($i = 0; $i < 3; $i++) {
    echo $user[$i], PHP_EOL;
}
