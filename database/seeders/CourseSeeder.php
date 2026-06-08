<?php

namespace Database\Seeders;

use App\Models\Topic;
use App\Models\Step;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Topic 1
        $htmlTopic = Topic::create([
            'title' => 'HTML: Struktur & Konten',
            'order' => 1,
        ]);

        $htmlTopic->steps()->createMany([
            [
                'title' => 'Pengenalan HTML',
                'slug' => 'html-pengenalan',
                'content' => 'HTML (HyperText Markup Language) adalah bahasa markup standar yang digunakan untuk membuat halaman web. HTML mendefinisikan struktur konten web menggunakan berbagai macam tag.',
                'code_example' => '<!DOCTYPE html>
<html>
<head>
    <title>Halaman Pertama Saya</title>
</head>
<body>
    <h1>Halo Dunia!</h1>
    <p>Ini adalah paragraf pertama saya di web.</p>
</body>
</html>',
                'xp_reward' => 20,
                'order' => 1,
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'video_duration' => '1:58',
                'video_title' => 'Video Pengenalan HTML Dasar',
                'video_description' => 'Dalam video singkat ini, Anda akan mempelajari kerangka kerja dasar HTML dan bagaimana browser membaca file HTML.',
            ],
            [
                'title' => 'Tag, Elemen & Atribut',
                'slug' => 'html-tag-elemen',
                'content' => 'Elemen HTML ditulis dengan tag pembuka, beberapa konten, dan tag penutup. Atribut memberikan informasi tambahan tentang elemen HTML.',
                'code_example' => '<!-- Tag pembuka, konten, tag penutup -->
<p class="text-bold">Ini adalah elemen paragraf dengan atribut class.</p>

<!-- Tag tunggal (self-closing) -->
<br>
<img src="gambar.jpg" alt="Deskripsi gambar">',
                'xp_reward' => 20,
                'order' => 2,
                'video_url' => 'https://www.w3schools.com/html/movie.mp4',
                'video_duration' => '2:30',
                'video_title' => 'Memahami Tag, Elemen, dan Atribut',
                'video_description' => 'Mari selami cara menulis tag HTML yang benar dan menggunakan atribut seperti class, id, src, dan href.',
            ],
            [
                'title' => 'Membuat Heading & Paragraf',
                'slug' => 'html-heading-paragraf',
                'content' => 'Heading didefinisikan dengan tag <h1> hingga <h6>. <h1> mendefinisikan heading paling penting, sedangkan <h6> heading yang paling tidak penting.',
                'code_example' => '<h1>Heading Utama (H1)</h1>
<h2>Sub-heading Tingkat 2 (H2)</h2>
<h3>Sub-heading Tingkat 3 (H3)</h3>

<p>Paragraf ditulis menggunakan tag p. Setiap paragraf otomatis akan membuat baris baru di browser.</p>',
                'xp_reward' => 20,
                'order' => 3,
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'video_duration' => '3:15',
                'video_title' => 'Struktur Teks dengan Heading dan Paragraf',
                'video_description' => 'Pelajari cara menyusun hierarki teks yang baik untuk kegunaan pengguna (HCI) dan keterbacaan mesin pencari (SEO).',
            ],
            [
                'title' => 'Menampilkan Gambar',
                'slug' => 'html-gambar',
                'content' => 'Gambar didefinisikan dengan tag <img>. Tag ini bersifat kosong (empty), hanya berisi atribut saja, dan tidak memerlukan tag penutup.',
                'code_example' => '<img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=800" 
     alt="Laptop di atas meja kerja modern" 
     width="600" 
     height="400">',
                'xp_reward' => 20,
                'order' => 4,
                'video_url' => 'https://www.w3schools.com/html/movie.mp4',
                'video_duration' => '2:45',
                'video_title' => 'Memasukkan Gambar dan Mengatur Alt Text',
                'video_description' => 'Bagaimana cara menampilkan gambar secara responsif serta pentingnya atribut alt untuk aksesibilitas (a11y).',
            ],
            [
                'title' => 'Membuat Link / Hyperlink',
                'slug' => 'html-link',
                'content' => 'Hyperlink didefinisikan dengan tag <a> (anchor). Atribut yang paling penting dari elemen <a> adalah href, yang menunjukkan tujuan link.',
                'code_example' => '<!-- Link internal atau eksternal -->
<a href="https://sahabatkoding.id" target="_blank">Kunjungi SahabatKoding</a>

<!-- Link jangkar ke ID tertentu -->
<a href="#bagian-konten">Lompat ke Konten</a>',
                'xp_reward' => 20,
                'order' => 5,
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'video_duration' => '3:00',
                'video_title' => 'Membuat Navigasi Antar Halaman dengan Link',
                'video_description' => 'Hubungkan halaman-halaman web Anda menggunakan anchor tag dan pahami penggunaan atribut target="_blank".',
            ],
            [
                'title' => 'Membuat List / Daftar',
                'slug' => 'html-list',
                'content' => 'Daftar berurutan didefinisikan dengan tag <ol>, daftar tidak berurutan didefinisikan dengan tag <ul>. Setiap item daftar menggunakan tag <li>.',
                'code_example' => '<h3>Daftar Belanja (Unordered)</h3>
<ul>
    <li>Beli susu kotak</li>
    <li>Beli buah apel</li>
</ul>

<h3>Langkah Memasak (Ordered)</h3>
<ol>
    <li>Rebus air hingga mendidih</li>
    <li>Masukkan mi instan</li>
</ol>',
                'xp_reward' => 20,
                'order' => 6,
                'video_url' => 'https://www.w3schools.com/html/movie.mp4',
                'video_duration' => '2:10',
                'video_title' => 'Membuat List Teratur dan Tidak Teratur',
                'video_description' => 'Menggunakan elemen list untuk mengelompokkan item atau informasi secara rapi pada antarmuka web.',
            ],
        ]);

        // Topic 2
        $cssTopic = Topic::create([
            'title' => 'CSS: Styling & Visual',
            'order' => 2,
        ]);

        $cssTopic->steps()->createMany([
            [
                'title' => 'Pengenalan CSS',
                'slug' => 'css-pengenalan',
                'content' => 'CSS (Cascading Style Sheets) digunakan untuk mengatur gaya visual dan tata letak halaman web. CSS memisahkan konten (HTML) dari presentasi/desain.',
                'code_example' => '/* Menghubungkan CSS di dalam tag <head> HTML */
<style>
    body {
        background-color: #f3f4f6;
        color: #1f2937;
        font-family: sans-serif;
    }
</style>',
                'xp_reward' => 20,
                'order' => 7,
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'video_duration' => '3:40',
                'video_title' => 'Dasar Menghias Web dengan CSS',
                'video_description' => 'Pahami perbedaan Inline CSS, Internal CSS, dan External CSS serta cara menghubungkannya.',
            ],
            [
                'title' => 'CSS Selector & Rule',
                'slug' => 'css-selector',
                'content' => 'CSS Selector digunakan untuk "mencari" atau "memilih" elemen HTML yang ingin Anda beri gaya.',
                'code_example' => '/* Selector Tag */
h1 {
    color: darkblue;
}

/* Selector Class (diawali titik) */
.highlight-text {
    font-weight: bold;
}

/* Selector ID (diawali tag pagar) */
#main-banner {
    padding: 20px;
}',
                'xp_reward' => 20,
                'order' => 8,
                'video_url' => 'https://www.w3schools.com/html/movie.mp4',
                'video_duration' => '4:12',
                'video_title' => 'Memahami CSS Selector Terpopuler',
                'video_description' => 'Pelajari cara menargetkan elemen HTML secara spesifik menggunakan class, id, tag, dan selector gabungan.',
            ],
            [
                'title' => 'Color & Background',
                'slug' => 'css-color',
                'content' => 'CSS memiliki berbagai properti untuk mengatur warna teks (`color`) dan latar belakang (`background-color`, `background-image`).',
                'code_example' => '.card {
    /* Menggunakan Hex Color, RGB, atau nama warna */
    color: #2d3748;
    background-color: rgba(255, 255, 255, 0.9);
    border: 1px solid #e2e8f0;
}',
                'xp_reward' => 20,
                'order' => 9,
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'video_duration' => '2:50',
                'video_title' => 'Mewarnai Elemen Web dengan Kreatif',
                'video_description' => 'Gunakan palet warna modern, transparansi RGBa, dan kode warna Hex untuk menciptakan estetika premium.',
            ],
            [
                'title' => 'Box Model (Margin, Border, Padding)',
                'slug' => 'css-box-model',
                'content' => 'Semua elemen HTML dapat dianggap sebagai kotak. Dalam CSS, istilah "Box Model" digunakan saat membicarakan desain dan tata letak.',
                'code_example' => '.box {
    width: 300px;
    padding: 20px;    /* Ruang di dalam border */
    border: 5px solid purple; /* Garis pembatas */
    margin: 15px;     /* Ruang di luar border */
}',
                'xp_reward' => 20,
                'order' => 10,
                'video_url' => 'https://www.w3schools.com/html/movie.mp4',
                'video_duration' => '4:35',
                'video_title' => 'Membedakan Margin, Border, dan Padding',
                'video_description' => 'Sering bingung bedanya margin dan padding? Video ini mengupas tuntas Box Model secara visual.',
            ],
            [
                'title' => 'Flexbox Layout Sederhana',
                'slug' => 'css-flexbox',
                'content' => 'Flexbox mempermudah perancangan tata letak satu dimensi yang fleksibel dan responsif tanpa menggunakan properti float.',
                'code_example' => '.container {
    display: flex;
    justify-content: space-between; /* Sejajar mendatar dengan spasi */
    align-items: center;        /* Rata tengah secara vertikal */
}

.item {
    flex: 1; /* Membagi ruang secara rata */
}',
                'xp_reward' => 20,
                'order' => 11,
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'video_duration' => '5:20',
                'video_title' => 'Layouting Modern dengan CSS Flexbox',
                'video_description' => 'Mengatur posisi sidebar, navbar, dan grid item dengan cepat dan responsif menggunakan Flexbox.',
            ],
            [
                'title' => 'Responsive Design Dasar',
                'slug' => 'css-responsive',
                'content' => 'Desain responsif membuat halaman web Anda terlihat bagus di semua perangkat (ponsel, tablet, desktop) dengan Media Queries.',
                'code_example' => '/* Gaya default (Mobile First) */
.content-wrapper {
    width: 100%;
}

/* Gaya untuk layar desktop (lebar min 768px) */
@media (min-width: 768px) {
    .content-wrapper {
        width: 80%;
        margin: 0 auto;
    }
}',
                'xp_reward' => 20,
                'order' => 12,
                'video_url' => 'https://www.w3schools.com/html/movie.mp4',
                'video_duration' => '4:50',
                'video_title' => 'Membuat Website Responsif & Mobile Friendly',
                'video_description' => 'Menerapkan media queries dasar agar tampilan website menyesuaikan layar gawai pengguna secara dinamis.',
            ],
        ]);
    }
}
