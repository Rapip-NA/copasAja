<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            'HTML' => 'Potongan kode elemen dan struktur HTML5 modern.',
            'CSS' => 'Styling CSS, Flexbox, Grid, dan utilitas Tailwind CSS.',
            'JavaScript' => 'Fungsi DOM, manipulasi array, dan script ES6+.',
            'PHP' => 'Fungsi murni PHP, helper arrays, dan koneksi PDO.',
            'Laravel' => 'Blade components, Eloquent scopes, dan routing.',
            'SQL' => 'Query database SQL, aggregation, dan join tabel.',
            'Python' => 'Script utilitas Python, manipulasi data JSON/CSV.',
            'Dart' => 'Kode Dart dan widget Flutter siap pakai.',
            'Go' => 'HTTP handlers, goroutines, dan middleware Go.',
        ];

        foreach ($categoriesData as $name => $desc) {
            Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'description' => $desc]
            );
        }
    }
}
