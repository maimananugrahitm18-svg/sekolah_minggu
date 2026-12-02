<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\Game;
use App\Models\GameCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Settings default
        Setting::setValue('app_name', 'SEKOLAH MINGGU DIGITAL – IMAN MENDROFA');
        Setting::setValue('church_name', 'Sekolah Minggu Iman Mendrofa');
        Setting::setValue('welcome_message', 'Selamat datang di Sekolah Minggu Digital! Mari belajar Firman Tuhan sambil bermain.');
        Setting::setValue('points_per_correct', '10');

        // 2. Admin & Guru
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Iman Mendrofa',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        User::updateOrCreate(
            ['username' => 'guru1'],
            [
                'name' => 'Kakak Pembina Sarah',
                'password' => Hash::make('guru1234'),
                'role' => 'teacher',
                'status' => 'active',
            ]
        );

        // 3. Kelas Sekolah Minggu
        $kelasKecil = SchoolClass::firstOrCreate(
            ['name' => 'Kelas Kecil (TK - SD 1)'],
            ['description' => 'Kelas anak usia 4 - 7 tahun', 'status' => 'active']
        );
        $kelasTengah = SchoolClass::firstOrCreate(
            ['name' => 'Kelas Tengah (SD 2 - 4)'],
            ['description' => 'Kelas anak usia 8 - 10 tahun', 'status' => 'active']
        );
        $kelasBesar = SchoolClass::firstOrCreate(
            ['name' => 'Kelas Besar (SD 5 - 6)'],
            ['description' => 'Kelas anak usia 11 - 12 tahun', 'status' => 'active']
        );

        // 4. Data Anak Contoh untuk Uji Coba
        $sampleChildren = [
            ['code' => 'BTH001', 'name' => 'Samuel Pratama', 'nickname' => 'Samuel', 'class' => $kelasTengah, 'avatar' => 'lion', 'pin' => '1234'],
            ['code' => 'BTH002', 'name' => 'Ester Wijaya', 'nickname' => 'Ester', 'class' => $kelasKecil, 'avatar' => 'lamb', 'pin' => '1234'],
            ['code' => 'BTH003', 'name' => 'Daud Santoso', 'nickname' => 'Daud', 'class' => $kelasBesar, 'avatar' => 'eagle', 'pin' => '1234'],
        ];

        foreach ($sampleChildren as $item) {
            $user = User::updateOrCreate(
                ['username' => $item['code']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make($item['pin']),
                    'role' => 'child',
                    'status' => 'active',
                ]
            );

            Child::updateOrCreate(
                ['participant_code' => $item['code']],
                [
                    'user_id' => $user->id,
                    'class_id' => $item['class']->id,
                    'nickname' => $item['nickname'],
                    'avatar' => $item['avatar'],
                    'status' => 'active',
                ]
            );
        }

        // 5. Kategori Permainan
        $catGambar = GameCategory::firstOrCreate(
            ['name' => 'Tebak Gambar'],
            ['description' => 'Mengenal tokoh dan kisah Alkitab lewat ilustrasi menarik.', 'icon' => 'image', 'status' => 'active']
        );
        $catTokoh = GameCategory::firstOrCreate(
            ['name' => 'Tebak Tokoh'],
            ['description' => 'Tebak siapa tokoh Alkitab berdasarkan petunjuk kisah.', 'icon' => 'users', 'status' => 'active']
        );
        $catKuis = GameCategory::firstOrCreate(
            ['name' => 'Kuis Alkitab'],
            ['description' => 'Uji pengetahuan Alkitab dengan pilihan ganda dan timer.', 'icon' => 'help-circle', 'status' => 'active']
        );
        $catAyat = GameCategory::firstOrCreate(
            ['name' => 'Susun Ayat'],
            ['description' => 'Susun kata-kata acak menjadi ayat hafalan Alkitab yang benar.', 'icon' => 'book-open', 'status' => 'active']
        );
        $catCerita = GameCategory::firstOrCreate(
            ['name' => 'Tebak Cerita'],
            ['description' => 'Cocokkan gambar dengan kisah Alkitab yang tepat.', 'icon' => 'sparkles', 'status' => 'active']
        );

        // 6. Permainan & Soal Awal
        $this->seedGames($catGambar, $catTokoh, $catKuis, $catAyat, $catCerita);

        // 7. Tebak Gambar Asah Otak & Edisi Natal (Rebus Sekolah Minggu)
        $this->call([
            TebakGambarRebusSeeder::class,
            TebakGambarNatalSeeder::class,
        ]);
    }

    private function seedGames($catGambar, $catTokoh, $catKuis, $catAyat, $catCerita): void
    {
        // Game 1: Tebak Gambar Alkitab
        $g1 = Game::firstOrCreate(
            ['slug' => 'tebak-gambar-alkitab-1'],
            [
                'category_id' => $catGambar->id,
                'title' => 'Tebak Gambar Alkitab',
                'description' => 'Perhatikan petunjuk gambar dan pilih jawaban yang benar!',
                'game_type' => 'tebak_gambar',
                'difficulty' => 'mudah',
                'duration' => 0,
                'status' => 'active',
            ]
        );
        if ($g1->questions()->count() === 0) {
            $this->createMcq($g1, 'Perhatikan ilustrasi kapal kayu besar di tengah air bah. Siapakah nabi yang membangun bahtera ini?', ['Nabi Nuh', 'Nabi Musa', 'Raja Daud', 'Nabi Yunus'], 0, 'Tuhan memerintahkan Nuh membangun bahtera untuk menyelamatkan keluarganya dan hewan-hewan dari air bah (Kejadian 6).', 1);
            $this->createMcq($g1, 'Perhatikan ilustrasi gembala muda dengan ketapel dan lima batu licin. Siapakah tokoh ini?', ['Daud', 'Goliat', 'Simson', 'Salomo'], 0, 'Daud mengalahkan Goliat hanya dengan ketapel, batu, dan iman kepada Tuhan (1 Samuel 17).', 2);
            $this->createMcq($g1, 'Perhatikan ilustrasi seorang nabi yang berada di dalam perut ikan besar. Siapakah dia?', ['Nabi Yunus', 'Nabi Elia', 'Rasul Petrus', 'Nabi Daniel'], 0, 'Yunus ditelan ikan besar selama tiga hari tiga malam sebelum akhirnya menaati perintah Tuhan pergi ke Niniwe.', 3);
        }

        // Game 2: Tebak Tokoh Alkitab
        $g2 = Game::firstOrCreate(
            ['slug' => 'tebak-tokoh-alkitab-1'],
            [
                'category_id' => $catTokoh->id,
                'title' => 'Tebak Tokoh Alkitab',
                'description' => 'Jawab pertanyaan tentang tokoh-tokoh hebat dalam Alkitab!',
                'game_type' => 'tebak_tokoh',
                'difficulty' => 'mudah',
                'duration' => 0,
                'status' => 'active',
            ]
        );
        if ($g2->questions()->count() === 0) {
            $this->createMcq($g2, 'Siapakah yang membangun bahtera besar atas perintah Tuhan?', ['Nabi Nuh', 'Abraham', 'Ishak', 'Yakub'], 0, 'Nuh membangun bahtera di atas tanah kering karena taat pada firman Tuhan.', 1);
            $this->createMcq($g2, 'Siapakah yang mengalahkan raksasa Goliat dengan kuasa Tuhan?', ['Daud', 'Saul', 'Yonatan', 'Yosua'], 0, 'Daud percaya bahwa Tuhan yang membantunya mengalahkan Goliat.', 2);
            $this->createMcq($g2, 'Siapakah yang ditelan ikan besar selama tiga hari tiga malam?', ['Yunus', 'Daniel', 'Musa', 'Paulus'], 0, 'Yunus berdoa di dalam perut ikan besar dan Tuhan menyelamatkannya.', 3);
            $this->createMcq($g2, 'Siapakah nama ibu Tuhan Yesus?', ['Maria', 'Marta', 'Ribka', 'Ester'], 0, 'Maria dipilih Allah untuk melahirkan Yesus Kristus di Betlehem.', 4);
        }

        // Game 3: Kuis Alkitab (dengan timer 120 detik)
        $g3 = Game::firstOrCreate(
            ['slug' => 'kuis-alkitab-seru'],
            [
                'category_id' => $catKuis->id,
                'title' => 'Kuis Alkitab Seru',
                'description' => 'Uji pengetahuan Alkitabmu sebelum waktu habis!',
                'game_type' => 'kuis',
                'difficulty' => 'sedang',
                'duration' => 120,
                'status' => 'active',
            ]
        );
        if ($g3->questions()->count() === 0) {
            $this->createMcq($g3, 'Di kota manakah Tuhan Yesus dilahirkan?', ['Betlehem', 'Yerusalem', 'Nazaret', 'Kapernaum'], 0, 'Yesus lahir di kota Betlehem di tanah Yudea (Matius 2:1).', 1);
            $this->createMcq($g3, 'Berapakah jumlah murid utama (rasul) Tuhan Yesus?', ['12 orang', '10 orang', '7 orang', '3 orang'], 0, 'Yesus memanggil 12 murid untuk mengikut Dia dan memberitakan Injil.', 2);
            $this->createMcq($g3, 'Apa nama kitab pertama dalam Alkitab?', ['Kejadian', 'Keluaran', 'Mazmur', 'Matius'], 0, 'Kitab Kejadian menceritakan penciptaan langit, bumi, dan awal mula umat manusia.', 3);
            $this->createMcq($g3, 'Siapakah pemimpin Israel yang membelah Laut Teberau dengan kuasa Tuhan?', ['Musa', 'Harun', 'Yosua', 'Samuel'], 0, 'Tuhan memakai tongkat Musa untuk membelah Laut Teberau agar bangsa Israel dapat menyeberang.', 4);
        }

        // Game 4: Susun Ayat Alkitab
        $g4 = Game::firstOrCreate(
            ['slug' => 'susun-ayat-hafalan'],
            [
                'category_id' => $catAyat->id,
                'title' => 'Susun Ayat Alkitab',
                'description' => 'Susun kata-kata yang diacak menjadi ayat hafalan yang tepat!',
                'game_type' => 'susun_ayat',
                'difficulty' => 'sedang',
                'duration' => 0,
                'status' => 'active',
            ]
        );
        if ($g4->questions()->count() === 0) {
            $this->createVerse($g4, 'Susunlah ayat Mazmur 23:1 berikut ini:', 'TUHAN ADALAH GEMBALAKU TAKKAN KEKURANGAN AKU', 'Mazmur 23:1 mengajarkan bahwa Tuhan memelihara kita seperti gembala menjaga domba-domba-Nya.', 1);
            $this->createVerse($g4, 'Susunlah ayat Filipi 4:13 berikut ini:', 'SEGALA PERKARA DAPAT KUTANGGUNG DI DALAM DIA', 'Bersama Kristus yang memberi kekuatan, kita dapat melewati setiap tantangan.', 2);
            $this->createVerse($g4, 'Susunlah ayat Amsal 1:7 (bagian awal):', 'TAKUT AKAN TUHAN ADALAH PERMULAAN PENGETAHUAN', 'Mengenal dan menghormati Tuhan adalah dasar hikmat yang sejati.', 3);
        }

        // Game 5: Tebak Cerita Alkitab
        $g5 = Game::firstOrCreate(
            ['slug' => 'tebak-cerita-alkitab'],
            [
                'category_id' => $catCerita->id,
                'title' => 'Tebak Cerita Alkitab',
                'description' => 'Pilih cerita Alkitab yang sesuai dengan deskripsi peristiwa!',
                'game_type' => 'tebak_cerita',
                'difficulty' => 'mudah',
                'duration' => 0,
                'status' => 'active',
            ]
        );
        if ($g5->questions()->count() === 0) {
            $this->createMcq($g5, 'Seorang anak kecil mempersembahkan 5 roti jelai dan 2 ikan kecil, lalu Yesus memberkati dan memberi makan 5.000 orang.', ['Mujizat 5 Roti dan 2 Ikan', 'Yesus Meredakan Badai', 'Perumpamaan Anak yang Hilang', 'Pernikahan di Kana'], 0, 'Dalam Yohanes 6:1-13, Tuhan Yesus melipatgandakan 5 roti dan 2 ikan dari seorang anak kecil.', 1);
            $this->createMcq($g5, 'Daniel dilempar ke dalam lubang yang penuh singa lapar karena tetap setia berdoa kepada Tuhan, namun Tuhan menutup mulut singa-singa itu.', ['Daniel di Gua Singa', 'Sadrakh Mesakh Abednego', 'Elia di Gunung Karmel', 'Yusuf di Mesir'], 0, 'Tuhan mengutus malaikat-Nya mengatupkan mulut singa-singa karena kesetiaan Daniel (Daniel 6).', 2);
            $this->createMcq($g5, 'Zakheus yang bertubuh pendek memanjat pohon ara agar dapat melihat Tuhan Yesus yang sedang lewat di kota Yerikho.', ['Yesus Mengunjungi Zakheus', 'Orang Samaria yang Murah Hati', 'Yesus Menyembuhkan Bartimeus', 'Yesus Berjalan di Atas Air'], 0, 'Yesus memanggil Zakheus turun dan menumpang di rumahnya (Lukas 19:1-10).', 3);
        }
    }

    private function createMcq(Game $game, string $prompt, array $options, int $correctIndex, string $explanation, int $order): void
    {
        $question = Question::create([
            'game_id' => $game->id,
            'question' => $prompt,
            'question_type' => 'multiple_choice',
            'explanation' => $explanation,
            'points' => 10,
            'order_number' => $order,
            'status' => 'active',
        ]);

        foreach ($options as $idx => $text) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct' => $idx === $correctIndex,
                'order_number' => $idx + 1,
            ]);
        }
    }

    private function createVerse(Game $game, string $prompt, string $verse, string $explanation, int $order): void
    {
        $question = Question::create([
            'game_id' => $game->id,
            'question' => $prompt,
            'question_type' => 'verse_arrange',
            'explanation' => $explanation,
            'points' => 10,
            'order_number' => $order,
            'status' => 'active',
        ]);

        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => $verse,
            'is_correct' => true,
            'order_number' => 1,
        ]);
    }
}
