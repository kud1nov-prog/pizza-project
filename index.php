<?php

require __DIR__ . '/vendor/autoload.php';

use App\MoscowPizzaStore;

$store = new MoscowPizzaStore();

$store->orderPizza("cheese");
echo str_repeat("-", 40) . "\n";
$store->orderPizza("hawaiian");
