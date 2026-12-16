<?php

namespace App;

use PizzaLib\Pizza;
use PizzaLib\PizzaStore;

class MoscowPizzaStore extends PizzaStore
{
    public function createPizza(string $type): Pizza
    {
        return match ($type) {
            "cheese"    => new CheesePizza(),
            "pepperoni" => new PepperoniPizza(),
            "hawaiian"  => new HawaiianPizza(),
            default     => throw new \InvalidArgumentException("Пиццы типа «$type» у нас нет"),
        };
    }
}
