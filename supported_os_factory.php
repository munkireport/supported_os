<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Supported_os_model::class, function (Faker\Generator $faker) {
    try {
        list($modelcode, $machine_name, $machine_model, $machine_desc, $cpu, $cores, $memory) =
            FakerDataStore::get('supported_os_factory', 'machine');
    } catch (\Throwable $th) {
        $machine_model = 'Mac14,15';
    }

    // Real: current_os 260600/270000, highest_supported often 260000, shipping_os model-era
    $current = $faker->randomElement([260600, 260600, 270000, 150200]);
    $shipping = $faker->randomElement([110001, 120400, 130400, 140100]);

    return [
        'current_os' => $current,
        'highest_supported' => 260000,
        'machine_id' => $machine_model,
        'last_touch' => (string) $faker->dateTimeBetween('-14 days')->format('U'),
        'shipping_os' => $shipping,
    ];
});
