<?php

// constructor

// Base class
class ClassName
{
    public function __construct()
    {
        echo 'This is a Car.';
    }
}

// Example
class Car
{
    public function __construct(
        public string $color = 'white',
        public string $model = 'N-BOX'
    ) {}

    public function getMessage(): string
    {
        return "My car is a {$this->color} {$this->model} !!";
    }
}

$myCar = new Car('red', 'V-BOX');
// $myCar = new Car(_, "V-BOX"); // ❌ Uncaught Error: Undefined constant "_"
// $myCar = new Car(model: "V-BOX"); // ✅ Used named arguments
// $myCar = new Car(color: "red", model: "V-BOX"); // ✅
echo $myCar->getMessage();
