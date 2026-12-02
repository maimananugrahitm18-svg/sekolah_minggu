<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameCategory;
use App\Models\MediaAsset;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TebakGambarRebusSeeder extends Seeder
{
    public const GAME_SLUG = 'tebak-gambar-asah-otak-alkitab';

    public function run(): void
    {
        self::seedRebusGame(
            slug: self::GAME_SLUG,
            title: 'Tebak Gambar Asah Otak',
            description: 'Gabungkan petunjuk gambar, tanda tambah (+), huruf disilang, dan ganti huruf menjadi frasa seru Alkitab!',
            thumbnail: '/images/tebak-gambar-rebus/01-jam-tangan.webp',
            folder: 'tebak-gambar-rebus',
            categorySlug: 'tebak-gambar-rebus',
            difficulty: 'sedang',
            puzzles: $this->puzzles(),
        );
    }

    /**
     * Memasukkan atau memperbarui satu permainan Tebak Gambar rebus beserta media, soal, dan opsinya secara idempoten.
     *
     * @param  array<int, array{order: int, filename: string, question: string, options: array<int, string>, correct_index: int, explanation: string}>  $puzzles
     */
    public static function seedRebusGame(
        string $slug,
        string $title,
        string $description,
        string $thumbnail,
        string $folder,
        string $categorySlug,
        string $difficulty,
        array $puzzles,
    ): Game {
        $category = GameCategory::firstOrCreate(
            ['name' => 'Tebak Gambar'],
            [
                'description' => 'Mengenal tokoh dan kisah Alkitab lewat ilustrasi menarik.',
                'icon' => 'image',
                'status' => 'active',
            ]
        );

        $uploaderId = User::where('role', 'admin')->value('id') ?? User::value('id');

        return DB::transaction(function () use ($category, $uploaderId, $slug, $title, $description, $thumbnail, $folder, $categorySlug, $difficulty, $puzzles) {
            $game = Game::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'title' => $title,
                    'description' => $description,
                    'thumbnail' => $thumbnail,
                    'game_type' => 'tebak_gambar',
                    'difficulty' => $difficulty,
                    'duration' => 0,
                    'status' => 'active',
                ]
            );

            foreach ($puzzles as $item) {
                $publicUrl = "/images/{$folder}/" . $item['filename'];
                $storagePath = "images/{$folder}/" . $item['filename'];
                $absPath = public_path($storagePath);
                $fileSize = is_file($absPath) ? (int) filesize($absPath) : 30000;

                $media = MediaAsset::updateOrCreate(
                    ['storage_path' => $storagePath],
                    [
                        'uploaded_by' => $uploaderId,
                        'filename' => $item['filename'],
                        'public_url' => $publicUrl,
                        'mime_type' => 'image/webp',
                        'file_size' => $fileSize,
                        'category' => $categorySlug,
                    ]
                );

                $question = Question::updateOrCreate(
                    [
                        'game_id' => $game->id,
                        'order_number' => $item['order'],
                    ],
                    [
                        'question' => $item['question'],
                        'question_type' => 'multiple_choice',
                        'image_id' => $media->id,
                        'explanation' => $item['explanation'],
                        'points' => 10,
                        'status' => 'active',
                    ]
                );

                if ($question->options()->count() === 0) {
                    foreach ($item['options'] as $idx => $optText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optText,
                            'is_correct' => $idx === $item['correct_index'],
                            'order_number' => $idx + 1,
                        ]);
                    }
                }
            }

            return $game;
        });
    }

    /**
     * @return array<int, array{
     *     order: int,
     *     filename: string,
     *     question: string,
     *     options: array<int, string>,
     *     correct_index: int,
     *     explanation: string
     * }>
     */
    private function puzzles(): array
    {
        return [
            [
                'order' => 1,
                'filename' => '01-jam-tangan.webp',
                'question' => 'Gabungkan kedua gambar ini menjadi sebuah kata! (Petunjuk: Dipakai di pergelangan)',
                'options' => ['Jam Tangan', 'Tangan Jam', 'Waktu Jari', 'Arloji Kaki'],
                'correct_index' => 0,
                'explanation' => 'JAM + TANGAN = JAM TANGAN! Seperti jam yang terus berputar, gunakan waktu kita untuk hal-hal baik bagi Tuhan.',
            ],
            [
                'order' => 2,
                'filename' => '02-domba-hilang.webp',
                'question' => 'Gabungkan gambar dan petunjuk huruf ini menjadi judul perumpamaan Tuhan Yesus!',
                'options' => ['Domba Tulang', 'Domba Putih', 'Domba Hilang', 'Domba Pulang'],
                'correct_index' => 2,
                'explanation' => 'DOMBA + H + ILANG (Tulang, TU=I) = DOMBA HILANG! Gembala yang baik rela mencari 1 domba-Nya yang tersesat (Lukas 15:4-7).',
            ],
            [
                'order' => 3,
                'filename' => '03-mata-air.webp',
                'question' => 'Gabungkan kedua gambar berikut menjadi sebuah istilah yang sering muncul di Alkitab!',
                'options' => ['Air Mata', 'Mata Air', 'Tetes Mata', 'Hujan Pagi'],
                'correct_index' => 1,
                'explanation' => 'MATA + AIR = MATA AIR! Tuhan memelihara umat-Nya bagaikan mata air yang menyegarkan di padang gurun.',
            ],
            [
                'order' => 4,
                'filename' => '04-buah-roh.webp',
                'question' => 'Baca petunjuk gambar dan huruf coret ini! Apakah jawabannya?',
                'options' => ['Buah Roti', 'Roti Manis', 'Panen Raya', 'Buah Roh'],
                'correct_index' => 3,
                'explanation' => 'BUAH + RO (Roti tanpa TI) + H = BUAH ROH! Yaitu kasih, sukacita, damai sejahtera, kesabaran, dan kebaikan (Galatia 5:22-23).',
            ],
            [
                'order' => 5,
                'filename' => '05-kaki-dian.webp',
                'question' => 'Tebak benda penerang di Bait Allah dan perumpamaan Yesus dari gambar ini!',
                'options' => ['Kaki Ikan', 'Kaki Dian', 'Jari Laut', 'Lampu Meja'],
                'correct_index' => 1,
                'explanation' => 'KAKI + D + IAN (Ikan tanpa K) = KAKI DIAN! Pelita diletakkan di atas kaki dian supaya menerangi seisi rumah (Matius 5:15).',
            ],
            [
                'order' => 6,
                'filename' => '06-roti-hidup.webp',
                'question' => 'Apa sebutan Tuhan Yesus tentang diri-Nya menurut Yohanes 6:35?',
                'options' => ['Roti Hidup', 'Roti Hidung', 'Makan Siang', 'Roti Hangat'],
                'correct_index' => 0,
                'explanation' => 'ROTI + HIDUP (Hidung, NG=P) = ROTI HIDUP! Yesus berkata, "Akulah roti hidup; barangsiapa datang kepada-Ku, ia tidak akan lapar lagi."',
            ],
            [
                'order' => 7,
                'filename' => '07-air-bah.webp',
                'question' => 'Peristiwa besar apakah yang terjadi pada zaman Nuh menurut petunjuk gambar ini?',
                'options' => ['Air Lidah', 'Ombak Besar', 'Hujan Deras', 'Air Bah'],
                'correct_index' => 3,
                'explanation' => 'AIR + B + AH (Lidah tanpa LID) = AIR BAH! Tuhan menyelamatkan Nuh, keluarganya, dan binatang di dalam bahtera.',
            ],
            [
                'order' => 8,
                'filename' => '08-laut-merah.webp',
                'question' => 'Laut apakah yang dibelah oleh Tuhan melalui tongkat Musa?',
                'options' => ['Laut Kamera', 'Sungai Yordan', 'Laut Merah', 'Pantai Indah'],
                'correct_index' => 2,
                'explanation' => 'LAUT + MERA (Kamera tanpa KA) + H = LAUT MERAH! Bangsa Israel berjalan di tanah yang kering saat menyeberangi Laut Merah.',
            ],
            [
                'order' => 9,
                'filename' => '09-rumah-doa.webp',
                'question' => 'Disebut apakah Bait Allah menurut pengajaran Tuhan Yesus?',
                'options' => ['Rumah Donat', 'Rumah Doa', 'Toko Roti', 'Istana Raja'],
                'correct_index' => 1,
                'explanation' => 'RUMAH + DO (Donat tanpa NAT) + A = RUMAH DOA! "Rumah-Ku akan disebut rumah doa" (Matius 21:13).',
            ],
            [
                'order' => 10,
                'filename' => '10-tali-kasih.webp',
                'question' => 'Dengan ikatan apakah Tuhan menuntun umat-Nya menurut gambar ini?',
                'options' => ['Tali Kaki', 'Ikat Sepatu', 'Gelang Tangan', 'Tali Kasih'],
                'correct_index' => 3,
                'explanation' => 'TALI + KASI (Kaki, KI=SI) + H = TALI KASIH! Tuhan mengasihi dan menuntun kita dengan tali kasih-Nya yang tak terputus.',
            ],
            [
                'order' => 11,
                'filename' => '11-bintang-timur.webp',
                'question' => 'Tanda apakah di langit yang menuntun orang Majus menjumpai Bayi Yesus?',
                'options' => ['Bintang Timur', 'Bintang Sumur', 'Bulan Purnama', 'Lampu Langit'],
                'correct_index' => 0,
                'explanation' => 'BINTANG + TI + MUR (Sumur tanpa SU) = BINTANG TIMUR! Orang Majus bersukacita melihat bintang timur memimpin mereka.',
            ],
            [
                'order' => 12,
                'filename' => '12-terang-dunia.webp',
                'question' => 'Menurut Matius 5:14, Tuhan memanggil kita untuk menjadi apa?',
                'options' => ['Terbang Keliling', 'Pesawat Bumi', 'Terang Dunia', 'Langit Biru'],
                'correct_index' => 2,
                'explanation' => 'TERANG (Terbang tanpa B) + DUNIA = TERANG DUNIA! Biarlah kebaikan kita bercahaya sehingga orang memuliakan Bapa di surga.',
            ],
            [
                'order' => 13,
                'filename' => '13-garam-dunia.webp',
                'question' => 'Selain menjadi terang, Tuhan Yesus juga memanggil anak-anak-Nya menjadi...',
                'options' => ['Gajah Dunia', 'Garam Dunia', 'Kebun Bumi', 'Gajah Besar'],
                'correct_index' => 1,
                'explanation' => 'GA (Gajah tanpa JAH) + RAM + DUNIA = GARAM DUNIA! Seperti garam memberi rasa, anak Sekolah Minggu membawa kebaikan bagi sesama.',
            ],
            [
                'order' => 14,
                'filename' => '14-hujan-berkat.webp',
                'question' => 'Janji pemeliharaan Tuhan apakah yang digambarkan oleh teka-teki ini?',
                'options' => ['Hujan Katak', 'Awan Cerah', 'Pelangi Kasih', 'Hujan Berkat'],
                'correct_index' => 3,
                'explanation' => 'HUJAN + BER + KAT (Katak tanpa AK) = HUJAN BERKAT! Tuhan mencurahkan berkat-Nya bagaikan hujan yang menyegarkan bumi.',
            ],
            [
                'order' => 15,
                'filename' => '15-hati-gembira.webp',
                'question' => 'Menurut Amsal 17:22, apa yang disebut sebagai obat yang manjur?',
                'options' => ['Hati Raja', 'Mahkota Cinta', 'Hati Gembira', 'Senyum Pagi'],
                'correct_index' => 2,
                'explanation' => 'HATI + GEM + BI + RA (Raja tanpa JA) = HATI GEMBIRA! "Hati yang gembira adalah obat yang manjur" (Amsal 17:22).',
            ],
        ];
    }
}
