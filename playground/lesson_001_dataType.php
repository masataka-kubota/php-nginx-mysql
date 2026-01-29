<?php

declare(strict_types=1);

namespace Lesson001;

echo 'Hello World';

$num = 10;
echo gettype($num), "\n";

$floatNum = 10.5;
echo gettype($floatNum), "\n";

$str = 'Hello World';
echo gettype($str), "\n";

$bool = true;
echo gettype($bool), "\n";

$arr = [1, 2, 3];
echo gettype($arr), "\n";

$arr2 = ['1', '2', '3'];
echo gettype($arr2), "\n";

class User
{
    public function __construct(
        public string $name,
        public int $age,
    ) {}
}

$user1 = new User('Jhn', 20);

echo gettype($user1).'<br>';
echo $user1->name.'<br>';
echo $user1->age.'<br>';

var_dump($user1);
print_r($user1);

$myGirlFriend = null;
echo gettype($myGirlFriend), "\n";
