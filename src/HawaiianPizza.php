<?php

namespace App;

use PizzaLib\Pizza;

class HawaiianPizza extends Pizza
{
    public function __construct()
    {
        $this->name = "Гавайская пицца";
        $this->sauce = "сливочный соус";
        $this->toppings = ["курица", "ананасы", "моцарелла", "кукуруза"];
    }
}
