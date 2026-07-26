<?php

/*
1. Evaluate expression.
2. If true, execute the block.
3. The block changes program state.
4. Evaluate the expression again.
5. Stop when the expression becomes false.
 */

$count = 1;

while ($count <= 5) {
    echo $count, PHP_EOL;

    $count++;
}

echo "Finished", PHP_EOL;
