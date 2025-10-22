<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VerifyEmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::where('email', 'teste@teste.com')->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
            echo "Email verificado para: " . $user->email . "\n";
        } else {
            echo "Usuário não encontrado\n";
        }
    }
}
