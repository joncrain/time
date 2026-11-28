<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Time_model::class, function (Faker\Generator $faker) {
    return [
        'timezone' => $faker->randomElement([
            'Europe/London',
            'Europe/Dublin',
            'America/New_York',
            'America/Los_Angeles',
            'Australia/Sydney',
        ]),
        'networktime_status' => $faker->randomElement(['0', '1']),
        'networktime_server' => $faker->randomElement([
            'time.apple.com',
            'time.euro.apple.com',
            'time.asia.apple.com',
        ]),
        'autotimezone' => $faker->randomElement(['0', '1']),
        'cur_local_time' => $faker->dateTimeBetween('-1 day')->format('Y-m-d H:i:s'),
        'location_enabled' => $faker->randomElement(['0', '1']),
        'automatic_time_only_enabled' => $faker->randomElement(['0', '1']),
        'automatic_time_zone_enabled' => $faker->randomElement(['0', '1']),
    ];
});
