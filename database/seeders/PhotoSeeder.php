<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\RoomType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PhotoSeeder extends Seeder
{
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function run(): void
    {
        $dir = database_path('seeders/photos');
        $count = 0;

        foreach (RoomType::all() as $room) {
            if ($path = $this->copy("{$dir}/kamar", $room->slug, 'room-types')) {
                $room->update(['image' => $path]);
                $count++;
            }
        }

        foreach (Article::all() as $article) {
            if ($path = $this->copy("{$dir}/artikel", $article->slug, 'articles')) {
                $article->update(['thumbnail' => $path]);
                $count++;
            }
        }

        $this->command?->info("{$count} foto bawaan dipasang.");
    }

    private function copy(string $sourceDir, string $slug, string $targetDir): ?string
    {
        foreach (self::EXTENSIONS as $ext) {
            $source = "{$sourceDir}/{$slug}.{$ext}";
            if (is_file($source)) {
                $target = "{$targetDir}/{$slug}.{$ext}";
                Storage::disk('public')->put($target, file_get_contents($source));

                return $target;
            }
        }

        return null;
    }
}