<?php

namespace Database\Seeders;

// Добавяме моделите, които ще ползваме
use App\Models\User;
use App\Models\Category;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Създаваме Потребители (от Ден 6)
        User::create([
            'name' => 'Иван Иванов',
            'email' => 'ivan@admin.local',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Елена Петрова',
            'email' => 'elena@frontend.local',
            'password' => Hash::make('password'),
            'role' => 'frontend',
        ]);

        User::create([
            'name' => 'Петър Георгиев',
            'email' => 'petar@backend.local',
            'password' => Hash::make('password'),
            'role' => 'backend',
        ]);

        // 2. Създаваме Категории (НОВО за Ден 7)
        $categories = ['Generative AI', 'Code Assistant', 'Chatbot', 'Image Generator', 'Productivity'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // 3. Създаваме Роли (НОВО за Ден 7)
        $roles = ['Software Engineer', 'Product Manager', 'Data Scientist', 'Designer', 'QA'];
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // 4. Добавяме AI инструменти (firstOrCreate по име)
        $this->call(ToolSeeder::class);
    }
}