<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Contact;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info('>>> DatabaseSeeder start');

        // リセット（FK対策）
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('contacts')->truncate();
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ① categories を先に入れる
        $this->command?->info('>>> Seeding categories...');
        $this->call(CategorySeeder::class);

        // ② category_id を取得（必ず5件ある状態）
        $categoryIds = Category::pluck('id')->all();

        // ③ contacts を分割で35件（確実に完走）
        $this->command?->info('>>> Seeding contacts (35)...');

        Contact::factory()->count(10)->state(fn () => [
            'category_id' => $categoryIds[array_rand($categoryIds)],
        ])->create();

        Contact::factory()->count(10)->state(fn () => [
            'category_id' => $categoryIds[array_rand($categoryIds)],
        ])->create();

        Contact::factory()->count(15)->state(fn () => [
            'category_id' => $categoryIds[array_rand($categoryIds)],
        ])->create();

        $this->command?->info('>>> DatabaseSeeder end');
    }
}
