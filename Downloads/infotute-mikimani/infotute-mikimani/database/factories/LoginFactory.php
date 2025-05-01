<?php

use Faker\Generator as Faker;

$factory->define(App\Login::class, function (Faker $faker) {
    return [
        'username' => $faker->name,
        'unique_id' => $faker->name,
    ];
});
