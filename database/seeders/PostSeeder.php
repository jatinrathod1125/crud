<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Ensure directory exists
        if (!Storage::disk('public')->exists('posts')) {
            Storage::disk('public')->makeDirectory('posts');
        }

        for ($i = 0; $i < 50; $i++) {
            // Generate a random image URL (using picsum or similar)
            // Or just create a dummy file
            $imageUrl = 'https://picsum.photos/640/480';
            $imageContent = Http::get($imageUrl)->body();
            $imageName = $faker->uuid . '.jpg';

            Storage::disk('public')->put('posts/' . $imageName, $imageContent);

            Post::create([
                'title' => $faker->sentence,
                'description' => $faker->paragraph,
                'image' => $imageName,
                'status' => $faker->boolean(80), // 80% chance of being true
            ]);
        }
    }
}
