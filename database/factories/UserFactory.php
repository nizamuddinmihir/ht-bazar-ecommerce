<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use App\Enums\Gender;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Upload\UploadInterface;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $uploadRepo = App::make(UploadInterface::class);
        $role       = Role::find(2);

        // $role = Role::inRandomOrder()->first(['id', 'permissions']);

        return [

            'name'          => $this->faker->unique()->name,
            'email'         => $this->faker->unique()->safeEmail,
            'phone'         => $this->faker->unique()->phoneNumber,
            'password'      => Hash::make('12345678'),
            'gender'        => Gender::MALE,
            'date_of_birth' => $this->faker->date(),
            'address'       => $this->faker->address,
            'role_id'       => $role->id,
            'permissions'   => $role->permissions ?? [],
            'email_verified_at' => now(),
            'image_id'      => $uploadRepo->uploadByPath("backend/images/avatar/user.png"),

        ];
    }
}
