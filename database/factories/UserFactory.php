<?php

use Faker\Generator as Faker;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| This directory should contain each of the model factory definitions for
| your application. Factories provide a convenient way to generate new
| model instances for testing / seeding your application's database.
|
*/

$factory->define(App\Model\User::class, function (Faker $faker) {
    $gender = $faker->randomElement(['male', 'female']);
    if($gender == 'male')
        $avatar = 'man-'.rand(1,4).'.png';
    else
        $avatar = 'girl-'.rand(1,4).'.png';
    return [
        'first_name' => $faker->firstName($gender),
        'last_name' => $faker->lastName,
        'gender' => $gender,
        'phone' => $faker->phoneNumber,
        'address' => $faker->address,
        'email' => $faker->unique()->safeEmail,
        'password' => bcrypt('password'),
        'avatar' => $avatar,
        'about' => $faker->text($maxNbChars = 200),
        'role' => 'user',
        'status' => TRUE,
        'remember_token' => Str::random(10),
    ];
});
