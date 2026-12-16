<?php

namespace App;

use PizzaLib\Pizza;

class CheesePizza extends Pizza
{
    public function __construct()
    {
        $this->name = "Сырная пицца";
        $this->sauce = "сырный соус";
        $this->toppings = ["моцарелла", "пармезан", "орегано"];
    }
}
