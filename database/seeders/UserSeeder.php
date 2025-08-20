<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Enums\Gender;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Upload\UploadInterface;

class UserSeeder extends Seeder
{
        private $uploadRepo;

        public function __construct(UploadInterface $uploadRepo)
        {
                $this->uploadRepo = $uploadRepo;
        }

        public function run()
        {
                $user                           = new User();
                $user->name                     = "Super Admin";
                $user->email                    = "superadmin@mihir.com";

                $user->password                 = Hash::make('12345678');
                $user->gender                   = Gender::MALE;
                $user->remember_token           = Str::random(10);
                $user->phone                    = "+8801792629556";

                $user->nid_number               = "33422";
                $user->image_id                 = $this->uploadRepo->uploadByPath("backend/images/avatar/user.png");
                $user->date_of_birth            = "2022-01-01";
                $user->address                  = "Mirpur-10, Dhaka-1216";
                $user->role_id                  = 1;
                $user->permissions              = Role::find($user->role_id)->permissions;
                $user->email_verified_at        = now();
                $user->save();

                $user                           = new User();
                $user->name                     = "Customer";
                $user->email                    = "customer@mihir.com";

                $user->password                 = Hash::make('12345678');
                $user->gender                   = Gender::MALE;
                $user->remember_token           = Str::random(10);
                $user->phone                    = "+8801792629550";

                $user->nid_number               = "33422";
                $user->image_id                 = $this->uploadRepo->uploadByPath("backend/images/avatar/user.png");
                $user->date_of_birth            = "2022-01-01";
                $user->address                  = "Mirpur-10, Dhaka-1216";
                $user->role_id                  = 2;
                $user->permissions              = Role::find($user->role_id)->permissions;
                $user->email_verified_at        = now();
                $user->save();
        }
}
