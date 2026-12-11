<?php

namespace Database\Factories\Brackets\AdminAuth\Models;

use Brackets\AdminAuth\Models\AdminUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** @extends Factory<AdminUser> */
class AdminUserFactory extends Factory
{
    protected $model = AdminUser::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->email(),
            'password' => Hash::make($this->faker->password()),
            'activated' => true,
            'forbidden' => $this->faker->boolean(),
            'language' => 'en',
            'created_at' => $this->faker->dateTime(),
            'updated_at' => $this->faker->dateTime(),
            'last_login_at' => $this->faker->dateTime(),
        ];
    }
}
