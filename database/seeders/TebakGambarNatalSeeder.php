<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TebakGambarNatalSeeder extends Seeder
{
    public const GAME_SLUG = 'tebak-gambar-edisi-natal';

    public function run(): void
    {
        TebakGambarRebusSeeder::seedRebusGame(
            slug: self::GAME_SLUG,
            title: 'Tebak Gambar Edisi Natal',
            description: '20 teka-teki tebak gambar spesial Natal untuk anak Sekolah Minggu! Gabungkan gambar & huruf jadi kata Natal seru.',
            thumbnail: '/images/tebak-gambar-natal/01-malam-kudus.webp',
            folder: 'tebak-gambar-natal',
            categorySlug: 'tebak-gambar-natal',
            difficulty: 'mudah',
            puzzles: $this->puzzles(),
        );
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
                'filename' => '01-malam-kudus.webp',
                'question' => 'Lagu Natal paling terkenal apakah yang digambarkan petunjuk ini?',
                'options' => ['Malam Kudus', 'Lampu Bus', 'Malam Cerah', 'Lampu Natal'],
                'correct_index' => 0,
                'explanation' => 'MA + LAM (Lampu tanpa PU) + KU + DUS (Bus, B=D) = MALAM KUDUS! Lagu "Malam Kudus" menceritakan malam damai saat Yesus lahir di Betlehem.',
            ],
            [
                'order' => 2,
                'filename' => '02-pohon-natal.webp',
                'question' => 'Hiasan hijau yang selalu hadir saat acara Natal Sekolah Minggu!',
                'options' => ['Pohon Tali', 'Pohon Natal', 'Taman Hijau', 'Pohon Terang'],
                'correct_index' => 1,
                'explanation' => 'POHON + NA + TAL (Tali tanpa I) = POHON NATAL! Daunnya yang hijau melambangkan kehidupan baru di dalam Yesus.',
            ],
            [
                'order' => 3,
                'filename' => '03-bayi-yesus.webp',
                'question' => 'Siapakah yang terbaring di dalam palungan pada malam Natal?',
                'options' => ['Bayi Tisu', 'Anak Kecil', 'Bayi Yesus', 'Bayi Tidur'],
                'correct_index' => 2,
                'explanation' => 'BAYI + YE + SU (Tisu tanpa TI) + S = BAYI YESUS! Para gembala menjumpai Maria, Yusuf, dan Bayi Yesus di palungan.',
            ],
            [
                'order' => 4,
                'filename' => '04-bintang-natal.webp',
                'question' => 'Gabungkan gambar dan petunjuk huruf ini menjadi hiasan puncak pohon Natal!',
                'options' => ['Bintang Nasi', 'Bulan Terang', 'Bintang Malam', 'Bintang Natal'],
                'correct_index' => 3,
                'explanation' => 'BINTANG + NATA (Nasi, SI=TA) + L = BINTANG NATAL! Bintang bercahaya menuntun orang Majus dari timur bertemu Yesus.',
            ],
            [
                'order' => 5,
                'filename' => '05-lonceng-natal.webp',
                'question' => 'Benda apakah yang berbunyi nyaring menyambut sukacita Natal?',
                'options' => ['Lonceng Natal', 'Lonceng Tangan', 'Bel Sekolah', 'Lonceng Pagi'],
                'correct_index' => 0,
                'explanation' => 'LONCENG + NA + TA (Tangan tanpa NGAN) + L = LONCENG NATAL! Dentang lonceng gereja mengajak kita bersorak memuji Tuhan.',
            ],
            [
                'order' => 6,
                'filename' => '06-kado-kasih.webp',
                'question' => 'Apa makna bingkisan indah yang kita bagikan kepada sesama saat Natal?',
                'options' => ['Kado Singa', 'Kado Kasih', 'Hadiah Ulang Tahun', 'Kotak Warna'],
                'correct_index' => 1,
                'explanation' => 'KADO + KA + SI (Singa tanpa NGA) + H = KADO KASIH! Natal mengingatkan kita untuk saling mengasihi dan berbagi.',
            ],
            [
                'order' => 7,
                'filename' => '07-kota-daud.webp',
                'question' => 'Sebutan lain untuk kota Betlehem tempat Yesus dilahirkan adalah...',
                'options' => ['Tangan Udang', 'Kota Udang', 'Kota Daud', 'Kota Raja'],
                'correct_index' => 2,
                'explanation' => 'KO + TA (Tangan tanpa NGAN) + DA + UD (Udang tanpa ANG) = KOTA DAUD! Yusuf dan Maria pergi ke Betlehem, kota Daud.',
            ],
            [
                'order' => 8,
                'filename' => '08-tiga-majus.webp',
                'question' => 'Siapakah tamu dari timur yang membawa emas, kemenyan, dan mur untuk Yesus?',
                'options' => ['Tiga Jus', 'Minum Jus', 'Orang Timur', 'Tiga Majus'],
                'correct_index' => 3,
                'explanation' => 'TIGA + MA + JUS = TIGA MAJUS! Orang-orang Majus datang menyembah Yesus dengan membawa persembahan terbaik.',
            ],
            [
                'order' => 9,
                'filename' => '09-lilin-terang.webp',
                'question' => 'Simbol malam Natal yang melambangkan Yesus sebagai Terang Dunia!',
                'options' => ['Lilin Terang', 'Lilin Terbang', 'Lampu Malam', 'Api Unggun'],
                'correct_index' => 0,
                'explanation' => 'LILIN + TERANG (Terbang tanpa B) = LILIN TERANG! Lilin Natal mengingatkan kita bahwa Yesus menerangi kegelapan.',
            ],
            [
                'order' => 10,
                'filename' => '10-kandang-domba.webp',
                'question' => 'Di manakah tempat sederhana yang menjadi tempat lahir Tuhan Yesus?',
                'options' => ['Panda Domba', 'Kandang Domba', 'Kandang Panda', 'Kebun Hewan'],
                'correct_index' => 1,
                'explanation' => 'KANDA (Panda, P=K) + NG + DOMBA = KANDANG DOMBA! Karena penginapan penuh, Yesus lahir di kandang domba yang sederhana.',
            ],
            [
                'order' => 11,
                'filename' => '11-gembala-domba.webp',
                'question' => 'Siapakah yang pertama kali menerima kabar kelahiran Yesus dari malaikat di padang?',
                'options' => ['Balon Domba', 'Penjaga Malam', 'Gembala Domba', 'Peternak Baik'],
                'correct_index' => 2,
                'explanation' => 'GEM + BALA (Balon, ON=A) + DOMBA = GEMBALA DOMBA! Para gembala bergegas pergi ke Betlehem memuji Allah.',
            ],
            [
                'order' => 12,
                'filename' => '12-raja-damai.webp',
                'question' => 'Gelar nubuat bagi Yesus yang lahir di hari Natal menurut Yesaya 9:5!',
                'options' => ['Raja Ikan', 'Mahkota Laut', 'Raja Timur', 'Raja Damai'],
                'correct_index' => 3,
                'explanation' => 'RAJA + DA + MA + I (Ikan tanpa KAN) = RAJA DAMAI! Yesus membawa damai sejahtera sejati ke dalam hati kita.',
            ],
            [
                'order' => 13,
                'filename' => '13-suka-cita.webp',
                'question' => 'Perasaan apakah yang memenuhi hati kita saat merayakan kelahiran Tuhan Yesus?',
                'options' => ['Suka Cita', 'Katak Tangan', 'Tersenyum Lebar', 'Pesta Kecil'],
                'correct_index' => 0,
                'explanation' => 'SU + KA (Katak tanpa TAK) + CI + TA (Tangan tanpa NGAN) = SUKA CITA! Malaikat membawa berita kesukaan besar bagi seluruh bangsa.',
            ],
            [
                'order' => 14,
                'filename' => '14-bunyi-lonceng.webp',
                'question' => 'Suara meriah yang terdengar di menara gereja pada malam Natal!',
                'options' => ['Nyanyi Lonceng', 'Bunyi Lonceng', 'Suara Merdu', 'Lagu Gereja'],
                'correct_index' => 1,
                'explanation' => 'BU + NYI (Nyanyi tanpa NYA) + LONCENG = BUNYI LONCENG! Mari bersorak gembira menyambut Sang Juruselamat.',
            ],
            [
                'order' => 15,
                'filename' => '15-hujan-salju.webp',
                'question' => 'Fenomena alam musim dingin yang sering menghiasi kartu ucapan Natal!',
                'options' => ['Hujan Jus', 'Awan Dingin', 'Hujan Salju', 'Es Krim'],
                'correct_index' => 2,
                'explanation' => 'HUJAN + SAL + JU (Jus tanpa S) = HUJAN SALJU! Putihnya salju melambangkan hati yang disucikan Tuhan.',
            ],
            [
                'order' => 16,
                'filename' => '16-hari-raya.webp',
                'question' => 'Natal diperingati setiap 25 Desember sebagai sebuah ... umat Kristen!',
                'options' => ['Matahari Raja', 'Siang Cerah', 'Ulang Tahun', 'Hari Raya'],
                'correct_index' => 3,
                'explanation' => 'HARI (Matahari tanpa MATA) + RAYA (Raja, J=Y) = HARI RAYA! Hari raya Natal penuh ucapan syukur bersama keluarga.',
            ],
            [
                'order' => 17,
                'filename' => '17-doa-syukur.webp',
                'question' => 'Ucapan apakah yang kita panjatkan kepada Tuhan atas kasih-Nya di hari Natal?',
                'options' => ['Doa Syukur', 'Donat Kursi', 'Pujian Pagi', 'Kue Kursi'],
                'correct_index' => 0,
                'explanation' => 'DO (Donat tanpa NAT) + A + SYU + KUR (Kursi tanpa SI) = DOA SYUKUR! Terima kasih Tuhan Yesus atas kelahiran-Mu bagi kami.',
            ],
            [
                'order' => 18,
                'filename' => '18-anak-tunggal.webp',
                'question' => 'Siapakah yang dikaruniakan Allah bagi dunia menurut Yohanes 3:16?',
                'options' => ['Anak Galon', 'Anak Tunggal', 'Air Minum', 'Keluarga Besar'],
                'correct_index' => 1,
                'explanation' => 'ANAK + TUNG + GAL (Galon tanpa ON) = ANAK TUNGGAL! Allah begitu mengasihi dunia sehingga mengaruniakan Anak-Nya yang tunggal.',
            ],
            [
                'order' => 19,
                'filename' => '19-cahaya-bintang.webp',
                'question' => 'Apakah yang bersinar terang di langit malam Betlehem menuntun para Majus?',
                'options' => ['Buaya Bintang', 'Sinar Pagi', 'Cahaya Bintang', 'Langit Biru'],
                'correct_index' => 2,
                'explanation' => 'CAH + AYA (Buaya tanpa BU) + BINTANG = CAHAYA BINTANG! Cahaya bintang bersinar menuntun sampai ke tempat Yesus.',
            ],
            [
                'order' => 20,
                'filename' => '20-selamat-natal.webp',
                'question' => 'Soal Terakhir! Gabungkan petunjuk ini menjadi ucapan sukacita untuk semua orang!',
                'options' => ['Tomat Bantal', 'Selamat Pagi', 'Salam Damai', 'Selamat Natal'],
                'correct_index' => 3,
                'explanation' => 'SELA + MAT (Tomat tanpa TO) + NA + TAL (Bantal tanpa BAN) = SELAMAT NATAL! Kiranya damai dan sukacita Natal menyertai kita semua.',
            ],
        ];
    }
}
