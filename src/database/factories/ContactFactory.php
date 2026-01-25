<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition()
    {
        $faker = \Faker\Factory::create('ja_JP');

        return [
            // category_id はSeeder側で上書きするのでダミー
            'category_id' => 1,

            'last_name'  => $faker->lastName(),
            'first_name' => $faker->firstName(),
            'gender'     => $faker->randomElement(['1:男性', '2:女性', '3:その他']),
            'email'      => $faker->unique()->safeEmail(),
            'tel'        => $faker->numerify('090########'),
            'address'    => $faker->address(),
            'building'   => $faker->optional()->secondaryAddress(),
            'detail'     => 'テストお問い合わせです。',
        ];
    }
}
