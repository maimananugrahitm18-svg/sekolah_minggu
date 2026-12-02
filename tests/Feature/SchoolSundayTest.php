<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\Question;
use App\Models\User;
use App\Services\GameScoringService;
use App\Services\MediaStorageService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SchoolSundayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_child_can_login_with_participant_code_and_pin(): void
    {
        $response = $this->followingRedirects()->post('/login', [
            'participant_code' => 'BTH001',
            'pin' => '1234',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Shalom, Samuel');
        $this->assertAuthenticated();
    }

    public function test_child_cannot_access_admin_or_teacher_dashboard(): void
    {
        $childUser = User::where('username', 'BTH001')->firstOrFail();

        $this->actingAs($childUser)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($childUser)->get('/teacher/dashboard')->assertStatus(403);
    }

    public function test_admin_and_teacher_can_login_and_access_their_dashboards(): void
    {
        $this->followingRedirects()->post('/staff/login', ['username' => 'admin', 'password' => 'admin1234'])
            ->assertStatus(200)
            ->assertSee('Dashboard Admin');

        $this->post('/logout');

        $this->followingRedirects()->post('/staff/login', ['username' => 'guru1', 'password' => 'guru1234'])
            ->assertStatus(200)
            ->assertSee('Dashboard Guru');
    }

    public function test_scoring_is_calculated_on_server_and_prevents_double_points(): void
    {
        $child = Child::where('participant_code', 'BTH001')->firstOrFail();
        $game = Game::where('game_type', 'tebak_tokoh')->with('questions.options')->firstOrFail();

        $scoring = app(GameScoringService::class);
        $session = $scoring->startSession($child, $game);

        foreach ($game->questions as $q) {
            $correctOpt = $q->options->firstWhere('is_correct', true);
            $scoring->submitAnswer($session, $q, $correctOpt->id);
        }

        $result1 = $scoring->completeSession($session);
        $pointsAfterFirst = $child->fresh()->total_points;

        // Panggil ulang completeSession untuk memastikan tidak ada poin ganda
        $result2 = $scoring->completeSession($session->fresh());
        $pointsAfterSecond = $child->fresh()->total_points;

        $this->assertGreaterThan(0, $result1['total_earned']);
        $this->assertEquals($pointsAfterFirst, $pointsAfterSecond);
        $this->assertEquals($result1['total_earned'], $result2['total_earned']);
        $this->assertEquals(1, $child->pointTransactions()->count());
    }

    public function test_verse_arrange_scoring_works_correctly(): void
    {
        $child = Child::where('participant_code', 'BTH001')->firstOrFail();
        $game = Game::where('game_type', 'susun_ayat')->with('questions.options')->firstOrFail();
        $question = $game->questions->first();

        $scoring = app(GameScoringService::class);
        $session = $scoring->startSession($child, $game);

        $answer = $scoring->submitAnswer(
            $session,
            $question,
            null,
            'tuhan adalah gembalaKu takkan kekurangan aku'
        );

        $this->assertTrue($answer->is_correct);
        $this->assertEquals(10, $answer->earned_points);
    }

    public function test_media_upload_converts_image_to_webp_on_s3_disk(): void
    {
        Storage::fake('s3');
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.bucket' => 'test-bucket',
            'filesystems.disks.s3.key' => 'test-key',
            'filesystems.disks.s3.url' => 'https://cdn.example.com',
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        $file = UploadedFile::fake()->image('noah-ark.png', 800, 600);

        $asset = app(MediaStorageService::class)->uploadImage($file, 'tokoh', $admin);

        $this->assertEquals('image/webp', $asset->mime_type);
        $this->assertStringEndsWith('.webp', $asset->filename);
        Storage::disk('s3')->assertExists($asset->storage_path);
    }

    public function test_teacher_and_admin_can_open_tv_presentation_mode_while_child_is_forbidden(): void
    {
        $game = Game::firstOrFail();
        $teacher = User::where('role', 'teacher')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $child = User::where('role', 'child')->firstOrFail();

        $this->actingAs($teacher)->get('/presentation')->assertStatus(200);
        $this->actingAs($teacher)->get("/presentation/{$game->id}")->assertStatus(200);
        $this->actingAs($admin)->get("/presentation/{$game->id}")->assertStatus(200);
        $this->actingAs($child)->get('/presentation')->assertStatus(403);
    }

    public function test_private_bucket_upload_generates_internal_signed_serve_route(): void
    {
        Storage::fake('s3');
        Storage::disk('s3')->buildTemporaryUrlsUsing(
            fn ($path, $expiration) => 'https://signed.example.com/' . $path
        );

        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.bucket' => 'private-bucket',
            'filesystems.disks.s3.key' => 'test-key',
            'filesystems.disks.s3.public_bucket' => false,
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        $file = UploadedFile::fake()->image('moses.png', 600, 600);

        $asset = app(MediaStorageService::class)->uploadImage($file, 'tokoh', $admin);

        $this->assertEquals('/media-asset/' . $asset->id, $asset->public_url);
        $this->actingAs($admin)
            ->get($asset->public_url)
            ->assertRedirect('https://signed.example.com/' . $asset->storage_path);
    }

    public function test_teacher_can_access_media_and_upload_image(): void
    {
        Storage::fake('s3');
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.bucket' => 'private-bucket',
            'filesystems.disks.s3.key' => 'test-key',
            'filesystems.disks.s3.public_bucket' => false,
        ]);

        $teacher = User::where('role', 'teacher')->firstOrFail();
        $this->actingAs($teacher)->get('/teacher/media')->assertStatus(200);

        $file = UploadedFile::fake()->image('david.png', 400, 400);
        $this->actingAs($teacher)->post('/teacher/media', [
            'image' => $file,
            'category' => 'tokoh',
        ])->assertRedirect();

        $this->assertDatabaseHas('media_assets', [
            'uploaded_by' => $teacher->id,
            'category' => 'tokoh',
        ]);
    }

    public function test_large_image_above_2mb_is_accepted_and_compressed(): void
    {
        Storage::fake('s3');
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.bucket' => 'private-bucket',
            'filesystems.disks.s3.key' => 'test-key',
            'filesystems.disks.s3.public_bucket' => false,
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        $largeFile = UploadedFile::fake()->image('banner.png', 2400, 1600)->size(4096);

        $this->actingAs($admin)
            ->post('/admin/media', [
                'image' => $largeFile,
                'category' => 'cerita',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('media_assets', [
            'category' => 'cerita',
            'mime_type' => 'image/webp',
        ]);
    }

    public function test_creating_question_requires_image_or_upload(): void
    {
        Storage::fake('s3');
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.bucket' => 'private-bucket',
            'filesystems.disks.s3.key' => 'test-key',
            'filesystems.disks.s3.public_bucket' => false,
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        $game = Game::firstOrFail();

        // Tanpa gambar -> gagal validasi
        $this->actingAs($admin)->post('/admin/questions', [
            'game_id' => $game->id,
            'question' => 'Siapakah yang membangun bahtera?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order_number' => 99,
            'status' => 'active',
            'options' => ['Nuh', 'Musa', 'Daud', 'Yunus'],
            'correct_option' => 0,
        ])->assertSessionHasErrors(['image_id', 'upload_image']);

        // Dengan upload gambar -> berhasil
        $this->actingAs($admin)->post('/admin/questions', [
            'game_id' => $game->id,
            'question' => 'Siapakah yang membangun bahtera?',
            'question_type' => 'multiple_choice',
            'upload_image' => UploadedFile::fake()->image('ark.png', 500, 400),
            'points' => 10,
            'order_number' => 99,
            'status' => 'active',
            'options' => ['Nuh', 'Musa', 'Daud', 'Yunus'],
            'correct_option' => 0,
        ])->assertSessionHasNoErrors();
    }

    public function test_tebak_gambar_rebus_games_are_seeded_idempotently_and_playable(): void
    {
        $childUser = User::where('username', 'BTH001')->firstOrFail();
        $teacher = User::where('role', 'teacher')->firstOrFail();

        $cases = [
            [
                'seeder' => \Database\Seeders\TebakGambarRebusSeeder::class,
                'slug' => \Database\Seeders\TebakGambarRebusSeeder::GAME_SLUG,
                'title' => 'Tebak Gambar Asah Otak',
                'prefix' => '/images/tebak-gambar-rebus/',
                'count' => 15,
            ],
            [
                'seeder' => \Database\Seeders\TebakGambarNatalSeeder::class,
                'slug' => \Database\Seeders\TebakGambarNatalSeeder::GAME_SLUG,
                'title' => 'Tebak Gambar Edisi Natal',
                'prefix' => '/images/tebak-gambar-natal/',
                'count' => 20,
            ],
        ];

        foreach ($cases as $case) {
            $game = Game::where('slug', $case['slug'])
                ->with(['activeQuestions.image', 'activeQuestions.options'])
                ->firstOrFail();

            $this->assertEquals('tebak_gambar', $game->game_type);
            $this->assertCount($case['count'], $game->activeQuestions);

            foreach ($game->activeQuestions as $q) {
                $this->assertNotNull($q->image);
                $this->assertStringStartsWith($case['prefix'], $q->image->public_url);
                $this->assertFileExists(public_path(ltrim($q->image->public_url, '/')));
                $this->assertCount(4, $q->options);
                $this->assertEquals(1, $q->options->where('is_correct', true)->count());
            }

            // Seed ulang harus tetap idempoten
            $this->seed($case['seeder']);
            $this->assertEquals($case['count'], $game->questions()->count());

            $this->actingAs($childUser)
                ->get(route('child.games.play', $game))
                ->assertStatus(200)
                ->assertSee($case['title']);

            $this->actingAs($teacher)
                ->get(route('presentation.show', $game))
                ->assertStatus(200)
                ->assertSee($case['title']);
        }
    }

    public function test_media_sync_backblaze_command_moves_local_assets_to_s3(): void
    {
        Storage::fake('s3');
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.bucket' => 'sekolah-minggu',
            'filesystems.disks.s3.key' => 'test-key',
            'filesystems.disks.s3.public_bucket' => false,
        ]);

        $this->artisan('media:sync-backblaze')
            ->assertExitCode(0);

        $rebusGame = Game::where('slug', \Database\Seeders\TebakGambarRebusSeeder::GAME_SLUG)->firstOrFail();
        $natalGame = Game::where('slug', \Database\Seeders\TebakGambarNatalSeeder::GAME_SLUG)->firstOrFail();

        $this->assertStringStartsWith('/media-asset/', (string) $rebusGame->thumbnail);
        $this->assertStringStartsWith('/media-asset/', (string) $natalGame->thumbnail);

        $movedAssets = \App\Models\MediaAsset::whereIn('category', ['tebak-gambar-rebus', 'tebak-gambar-natal'])->get();
        $this->assertCount(35, $movedAssets);

        foreach ($movedAssets as $asset) {
            $this->assertStringStartsWith('games/tebak-gambar-', $asset->storage_path);
            $this->assertEquals('/media-asset/' . $asset->id, $asset->public_url);
            Storage::disk('s3')->assertExists($asset->storage_path);
        }

        // Jalankan ulang harus tetap aman (idempoten)
        $this->artisan('media:sync-backblaze')
            ->assertExitCode(0);
    }
}
