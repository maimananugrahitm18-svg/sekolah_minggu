<?php

use App\Models\Game;
use App\Models\User;
use Database\Seeders\TebakGambarRebusSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (! User::query()->exists()) {
            return;
        }

        if (Game::where('slug', TebakGambarRebusSeeder::GAME_SLUG)->exists()) {
            return;
        }

        (new TebakGambarRebusSeeder())->run();
    }

    public function down(): void
    {
        $game = Game::where('slug', TebakGambarRebusSeeder::GAME_SLUG)->first();
        if ($game) {
            $game->delete();
        }
    }
};
