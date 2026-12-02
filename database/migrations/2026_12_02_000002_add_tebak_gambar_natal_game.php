<?php

use App\Models\Game;
use App\Models\User;
use Database\Seeders\TebakGambarNatalSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (! User::query()->exists()) {
            return;
        }

        if (Game::where('slug', TebakGambarNatalSeeder::GAME_SLUG)->exists()) {
            return;
        }

        (new TebakGambarNatalSeeder())->run();
    }

    public function down(): void
    {
        $game = Game::where('slug', TebakGambarNatalSeeder::GAME_SLUG)->first();
        if ($game) {
            $game->delete();
        }
    }
};
