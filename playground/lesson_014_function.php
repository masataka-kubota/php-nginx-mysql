<?php

function makeDish(string $dishName): string
{
    return "This is {$dishName} !!!";
}

$sushi = makeDish('Sushi');
echo $sushi;

function makeTempura(string ...$ingredients): string
{
    $description = 'This Tempura is made with ';
    foreach ($ingredients as $ingredient) {
        $description .= "{$ingredient}, ";
    }

    return rtrim($description, ', '); // rtrim is for remove last comma
}

$tempura = makeTempura('Tuna', 'Egg', 'Nori');
echo $tempura;
