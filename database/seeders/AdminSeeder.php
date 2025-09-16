<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // افترضنا أن جدول الأدمن هو users

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@socialspark.com'], // البريد الإلكتروني للأدمن
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'), // كلمة المرور
                'is_admin' => true, // إذا لديك حقل يميز الأدمن
            ]
        );
    }
}
