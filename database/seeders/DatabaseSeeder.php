<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $companyUser = User::firstOrCreate(
            ['email' => 'oportunidades@codevagas.local'],
            ['name' => 'Equipa CodeVagas', 'password' => 'password', 'role' => 'company'],
        );

        Company::firstOrCreate(
            ['user_id' => $companyUser->id],
            ['company_name' => 'CodeVagas Parceiros'],
        );

        $this->call(LearningCourseSeeder::class);
    }
}
