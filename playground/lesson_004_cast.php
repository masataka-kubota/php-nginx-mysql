<?php

// int
$variable = "10";
echo gettype($variable), "\n";
$variable = (int) $variable;
echo gettype($variable), "\n";

// float
$variable = "10.5";
echo gettype($variable), "\n";
$variable = (float) $variable;
echo gettype($variable), "\n";

// string
$variable = 10;
echo gettype($variable), "\n";
$variable = (string) $variable;
echo gettype($variable), "\n";

// boolean
$variable = "true";
echo gettype($variable), "\n";
$variable = (bool) $variable;
echo gettype($variable), "\n";

// array
$variable = "1, 2, 3";
echo gettype($variable), "\n";
$variable = (array) $variable;
echo gettype($variable), "\n";

// object
$variable = "Jhn";
echo gettype($variable), "\n";
$variable = (object) $variable;
echo gettype($variable), "\n";

// NULL
$variable = "null";
echo gettype($variable), "\n";
// unset($variable); // ❌
$variable = null; // ✅
echo gettype($variable), "\n";
