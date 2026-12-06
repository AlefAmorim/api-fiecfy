<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Artist;
use  App\Models\Album;
use App\Models\Playlist;
use App\Models\Song;
use Database\Factories\PlaylistFactory;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'Dev User',
            'email' => 'dev@dev.com',
            "password" => "Teste@123"
        ]);
        User::factory(20)->create();
        $this->call(GenreSeeder::class); // Chama um seeder específicando a classe do seeder
        Artist::factory(10)->create();
        Album::factory(10)->create();
        Song::create([
            "title" => "Royalty",
            "album_id" => 1,
            "genre_id" => 8,
            "duration_seconds" => 223,
            "is_explicit" => false,
            "track_number" => 1,
            "audio_path" => "/storage/defaults/song/Egzod, Maestro Chives, Neoni - Royalty [NCS Release].mp3",
            "cover_image" => "/storage/defaults/song/royalty.jpeg"
        ]);
        Song::factory(50)->create();
        Playlist::factory(20)
            ->afterCreating(function (Playlist $playlist) {
                $songs = Song::inRandomOrder()->limit(3)->get();
                $playlist->songs()->attach($songs);
            })
            ->create();
    }
}
