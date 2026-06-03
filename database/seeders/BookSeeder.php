<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $fiksi          = Category::where('slug', 'fiksi')->first()->id;
        $nonFiksi       = Category::where('slug', 'non-fiksi')->first()->id;
        $sainsTek       = Category::where('slug', 'sains-teknologi')->first()->id;
        $sejarah        = Category::where('slug', 'sejarah')->first()->id;
        $bisnis         = Category::where('slug', 'bisnis-ekonomi')->first()->id;
        $filsafat       = Category::where('slug', 'filsafat')->first()->id;
        $pendidikan     = Category::where('slug', 'pendidikan')->first()->id;

        $books = [
            [
                'category_id'      => $fiksi,
                'title'            => 'Bayangan di Tepi Sungai',
                'author'           => 'Arief Nugroho',
                'publisher'        => 'Penerbit Nusantara',
                'publication_year' => 2021,
                'description'      => 'Novel tentang seorang pemuda yang menemukan rahasia kelam masa lalu keluarganya di sebuah desa terpencil.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $fiksi,
                'title'            => 'Langit Tanpa Batas',
                'author'           => 'Sari Dewi Puspita',
                'publisher'        => 'Gramedia Pustaka',
                'publication_year' => 2020,
                'description'      => 'Kisah petualangan seorang pilot wanita pertama Indonesia yang mendobrak batasan gender di industri penerbangan.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $fiksi,
                'title'            => 'Rumah di Ujung Jalan',
                'author'           => 'Budi Santoso',
                'publisher'        => 'Mizan Pustaka',
                'publication_year' => 2019,
                'description'      => 'Sebuah cerita tentang persahabatan yang diuji oleh waktu dan jarak antara dua sahabat lama.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $fiksi,
                'title'            => 'Musim Hujan Terakhir',
                'author'           => 'Dian Rahayu',
                'publisher'        => 'Bentang Pustaka',
                'publication_year' => 2022,
                'description'      => 'Novel romantis berlatar kota Yogyakarta tentang cinta yang tersimpan selama bertahun-tahun.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $nonFiksi,
                'title'            => 'Cara Kerja Pikiran Manusia',
                'author'           => 'Prof. Hartanto Wijaya',
                'publisher'        => 'Erlangga',
                'publication_year' => 2020,
                'description'      => 'Penjelasan mendalam tentang psikologi kognitif dan bagaimana otak manusia memproses informasi sehari-hari.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $nonFiksi,
                'title'            => 'Hidup Sehat di Era Modern',
                'author'           => 'dr. Ratna Sari',
                'publisher'        => 'Kompas Media',
                'publication_year' => 2023,
                'description'      => 'Panduan praktis menjaga kesehatan fisik dan mental di tengah gaya hidup serba cepat zaman sekarang.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sainsTek,
                'title'            => 'Pengantar Kecerdasan Buatan',
                'author'           => 'Rizky Firmansyah',
                'publisher'        => 'Informatika Bandung',
                'publication_year' => 2022,
                'description'      => 'Buku teks komprehensif yang membahas dasar-dasar machine learning, deep learning, dan aplikasinya.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sainsTek,
                'title'            => 'Pemrograman Web Modern',
                'author'           => 'Andi Kurniawan',
                'publisher'        => 'Andi Publisher',
                'publication_year' => 2021,
                'description'      => 'Panduan lengkap membangun aplikasi web modern menggunakan framework terkini dan best practice industri.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sainsTek,
                'title'            => 'Keamanan Siber untuk Pemula',
                'author'           => 'Hendra Prasetyo',
                'publisher'        => 'Elex Media',
                'publication_year' => 2023,
                'description'      => 'Memahami dasar-dasar cybersecurity dan cara melindungi aset digital pribadi maupun organisasi.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sejarah,
                'title'            => 'Jejak Kerajaan Nusantara',
                'author'           => 'Dr. Muhamad Fauzi',
                'publisher'        => 'Balai Pustaka',
                'publication_year' => 2018,
                'description'      => 'Rekonstruksi sejarah kerajaan-kerajaan besar di Nusantara dari abad ke-7 hingga masa kolonial.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sejarah,
                'title'            => 'Revolusi yang Terlupakan',
                'author'           => 'Bambang Irawan',
                'publisher'        => 'Yayasan Obor Indonesia',
                'publication_year' => 2017,
                'description'      => 'Menelusuri peran rakyat jelata dalam perjuangan kemerdekaan Indonesia yang jarang ditulis dalam buku sejarah resmi.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sejarah,
                'title'            => 'Perang di Tanah Melayu',
                'author'           => 'Yusuf Harahap',
                'publisher'        => 'Penerbit USU Press',
                'publication_year' => 2019,
                'description'      => 'Kronik pertempuran dan diplomasi di tanah Melayu selama masa pendudukan asing abad ke-19.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $bisnis,
                'title'            => 'Membangun Startup dari Nol',
                'author'           => 'Kevin Santosa',
                'publisher'        => 'Gramedia Pustaka',
                'publication_year' => 2022,
                'description'      => 'Perjalanan nyata seorang founder dalam membangun bisnis teknologi dari garasi hingga valuasi miliaran rupiah.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $bisnis,
                'title'            => 'Investasi Cerdas Generasi Muda',
                'author'           => 'Fina Agustina',
                'publisher'        => 'Kompas Gramedia',
                'publication_year' => 2021,
                'description'      => 'Strategi investasi saham, reksa dana, dan aset digital yang cocok untuk generasi milenial dan Gen Z.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $bisnis,
                'title'            => 'Manajemen UMKM Era Digital',
                'author'           => 'Teguh Prasetyo',
                'publisher'        => 'Prenada Media',
                'publication_year' => 2020,
                'description'      => 'Panduan transformasi digital untuk pelaku usaha mikro kecil dan menengah agar tetap relevan dan kompetitif.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $filsafat,
                'title'            => 'Mencari Makna di Tengah Kebisingan',
                'author'           => 'Dr. Irfan Hasibuan',
                'publisher'        => 'Mizan',
                'publication_year' => 2020,
                'description'      => 'Renungan filosofis tentang bagaimana menemukan ketenangan dan makna hidup di tengah hiruk pikuk dunia modern.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $filsafat,
                'title'            => 'Etika di Persimpangan Zaman',
                'author'           => 'Prof. Lestari Handayani',
                'publisher'        => 'Penerbit UI Press',
                'publication_year' => 2018,
                'description'      => 'Kajian mendalam tentang dilema etis yang dihadapi manusia modern dalam berbagai aspek kehidupan.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $pendidikan,
                'title'            => 'Strategi Belajar Efektif',
                'author'           => 'Nina Kartika',
                'publisher'        => 'Rosda Karya',
                'publication_year' => 2021,
                'description'      => 'Teknik dan metode belajar berbasis neurosains untuk memaksimalkan daya serap dan retensi informasi.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $pendidikan,
                'title'            => 'Kurikulum Merdeka dalam Praktik',
                'author'           => 'Drs. Agus Supriyadi',
                'publisher'        => 'Erlangga',
                'publication_year' => 2023,
                'description'      => 'Panduan implementasi Kurikulum Merdeka bagi guru dan kepala sekolah di berbagai jenjang pendidikan.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $pendidikan,
                'title'            => 'Psikologi Pendidikan Anak',
                'author'           => 'Dr. Wulandari Kusuma',
                'publisher'        => 'Bumi Aksara',
                'publication_year' => 2019,
                'description'      => 'Memahami tumbuh kembang psikologis anak usia sekolah dan cara menciptakan lingkungan belajar yang kondusif.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $sainsTek,
                'title'            => 'Basis Data Relasional Modern',
                'author'           => 'Gunawan Setiadi',
                'publisher'        => 'Informatika Bandung',
                'publication_year' => 2022,
                'description'      => 'Konsep dan implementasi database relasional menggunakan PostgreSQL dengan pendekatan praktis berbasis studi kasus.',
                'cover_image_path' => null,
            ],
            [
                'category_id'      => $fiksi,
                'title'            => 'Kota yang Tidak Pernah Tidur',
                'author'           => 'Laila Nurhayati',
                'publisher'        => 'Bentang Pustaka',
                'publication_year' => 2023,
                'description'      => 'Distopia futuristik berlatar Jakarta 2050 di mana manusia dan mesin hidup berdampingan dalam ketegangan yang rapuh.',
                'cover_image_path' => null,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
