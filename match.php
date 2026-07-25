<?php


declare(strict_types=1);

$day = 6;

$dayName = match ($day) {
    1 => "Monday",
    2 => "Tuesday",
    3 => "Wednesday",
    4 => "Thursday",
    5 => "Friday",
    6 => "Saturday",
    7 => "Sunday",
    default => "Invalid Day",
};

echo $dayName, PHP_EOL;
