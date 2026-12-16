<?php

namespace App;

use PizzaLib\Pizza;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        $this->name = "Пицца Пепперони";
        $this->sauce = "томатный соус";
        $this->toppings = ["пепперони", "моцарелла", "болгарский перец"];
    }
}
