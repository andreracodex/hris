<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserSettingFactory extends Factory
{
    private static $order = 1;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'user_id'=> self::$order++,
            'avatar'=> '/assets/images/dashboard/1.png',
            'status' => 'New',
            'layout_type' => 'ltr',
        ];
    }
}
