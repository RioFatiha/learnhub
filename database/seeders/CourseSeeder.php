<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\LessonContent;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $swDev = Category::where('slug', 'software-development')->first();
        $networking = Category::where('slug', 'computer-networking')->first();

        if (!$swDev || !$networking) {
            $this->command->warn('Jalankan CategorySeeder terlebih dahulu.');
            return;
        }

        $this->seedWebDevelopmentCourse($swDev);
        $this->seedPythonCourse($swDev);
        $this->seedNetworkingFundamentalsCourse($networking);
        $this->seedLinuxAdminCourse($networking);
    }

    private function seedWebDevelopmentCourse(Category $category): void
    {
        $course = Course::firstOrCreate(
            ['slug' => 'dasar-pengembangan-web'],
            [
                'category_id' => $category->id,
                'title' => 'Dasar Pengembangan Web',
                'description' => 'Pelajari HTML, CSS, dan JavaScript dari nol. Kursus ini dirancang untuk pemula yang ingin membangun website pertama mereka. Anda akan mempelajari struktur halaman web, styling, dan interaktivitas dasar.',
                'price' => 149000,
                'level' => 'beginner',
                'status' => 'published',
            ]
        );

        $this->createChaptersForWebDev($course);
    }

    private function seedPythonCourse(Category $category): void
    {
        $course = Course::firstOrCreate(
            ['slug' => 'python-untuk-pemula'],
            [
                'category_id' => $category->id,
                'title' => 'Python untuk Pemula',
                'description' => 'Mulai perjalanan pemrograman Anda dengan Python. Bahasa yang mudah dipelajari dan banyak digunakan di industri. Cocok untuk yang belum pernah coding sebelumnya.',
                'price' => 199000,
                'level' => 'beginner',
                'status' => 'published',
            ]
        );

        $this->createChaptersForPython($course);
    }

    private function seedNetworkingFundamentalsCourse(Category $category): void
    {
        $course = Course::firstOrCreate(
            ['slug' => 'dasar-jaringan-komputer'],
            [
                'category_id' => $category->id,
                'title' => 'Dasar Jaringan Komputer',
                'description' => 'Pahami konsep jaringan komputer dari dasar: model OSI, TCP/IP, subnetting, dan konfigurasi perangkat jaringan. Pondasi penting untuk karir di bidang IT infrastructure.',
                'price' => 179000,
                'level' => 'beginner',
                'status' => 'published',
            ]
        );

        $this->createChaptersForNetworking($course);
    }

    private function seedLinuxAdminCourse(Category $category): void
    {
        $course = Course::firstOrCreate(
            ['slug' => 'administrasi-linux-server'],
            [
                'category_id' => $category->id,
                'title' => 'Administrasi Linux Server',
                'description' => 'Pelajari administrasi server Linux untuk kebutuhan profesional. Mulai dari instalasi, manajemen user, konfigurasi service, hingga dasar keamanan server.',
                'price' => 249000,
                'level' => 'intermediate',
                'status' => 'published',
            ]
        );

        $this->createChaptersForLinux($course);
    }

    private function createChaptersForWebDev(Course $course): void
    {
        if ($course->chapters()->exists()) return;

        // Chapter 1: HTML
        $ch1 = Chapter::create(['course_id' => $course->id, 'title' => 'Mengenal HTML', 'order_number' => 1]);

        $l1 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Apa Itu HTML?', 'order_number' => 1, 'is_preview' => true]);
        LessonContent::create([
            'lesson_id' => $l1->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "HTML (HyperText Markup Language) adalah bahasa markup standar yang digunakan untuk membuat halaman web. HTML mendeskripsikan struktur dari sebuah halaman web menggunakan elemen-elemen yang disebut tag.\n\nSetiap halaman web yang Anda lihat di internet dibangun menggunakan HTML sebagai fondasinya. Browser membaca kode HTML dan menampilkannya sebagai halaman yang dapat dilihat oleh pengguna.\n\nBeberapa hal penting tentang HTML:\n- HTML bukan bahasa pemrograman, melainkan bahasa markup\n- HTML menggunakan tag untuk menandai elemen\n- File HTML memiliki ekstensi .html atau .htm\n- HTML bekerja bersama CSS dan JavaScript untuk membuat website yang lengkap",
        ]);
        LessonContent::create([
            'lesson_id' => $l1->id, 'content_type' => 'video', 'order_number' => 2,
            'video_url' => 'https://www.youtube.com/watch?v=qz0aGYrrlhU',
        ]);

        $l2 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Struktur Dasar HTML', 'order_number' => 2]);
        LessonContent::create([
            'lesson_id' => $l2->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Setiap dokumen HTML memiliki struktur dasar yang terdiri dari beberapa bagian penting:\n\n<!DOCTYPE html> — Deklarasi tipe dokumen\n<html> — Elemen root dari halaman\n<head> — Berisi metadata (title, link CSS, dsb.)\n<body> — Berisi konten yang ditampilkan di browser\n\nContoh struktur dasar:\n\n<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n    <meta charset=\"UTF-8\">\n    <title>Halaman Pertama Saya</title>\n</head>\n<body>\n    <h1>Halo Dunia!</h1>\n    <p>Ini adalah halaman web pertama saya.</p>\n</body>\n</html>\n\nSetiap tag pembuka (<tag>) biasanya memiliki tag penutup (</tag>). Beberapa tag bersifat self-closing seperti <br>, <img>, dan <input>.",
        ]);

        $l3 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Tag-Tag Penting di HTML', 'order_number' => 3]);
        LessonContent::create([
            'lesson_id' => $l3->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Berikut tag-tag HTML yang paling sering digunakan:\n\nHeading: <h1> sampai <h6> untuk judul dengan tingkatan berbeda\nParagraf: <p> untuk teks paragraf\nLink: <a href=\"url\"> untuk hyperlink\nGambar: <img src=\"path\" alt=\"deskripsi\">\nList: <ul> (unordered) dan <ol> (ordered) dengan <li>\nDiv: <div> untuk pengelompokan elemen\nSpan: <span> untuk menandai teks inline\nForm: <form>, <input>, <button>, <textarea>, <select>\nTabel: <table>, <tr>, <th>, <td>\n\nSemantic tags (HTML5):\n<header> — bagian atas halaman\n<nav> — navigasi\n<main> — konten utama\n<section> — bagian konten\n<article> — konten artikel\n<footer> — bagian bawah halaman",
        ]);

        // Quiz for Chapter 1
        $quiz = Quiz::create(['lesson_id' => $l3->id, 'title' => 'Kuis: Mengenal HTML', 'passing_score' => 60]);

        $q1 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Apa kepanjangan dari HTML?', 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'Hyper Text Markup Language', 'is_correct' => true, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'High Text Making Language', 'is_correct' => false, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'Hyper Transfer Markup Language', 'is_correct' => false, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'Home Tool Markup Language', 'is_correct' => false, 'order_number' => 4]);

        $q2 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Tag mana yang digunakan untuk membuat paragraf?', 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '<paragraph>', 'is_correct' => false, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '<p>', 'is_correct' => true, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '<text>', 'is_correct' => false, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '<par>', 'is_correct' => false, 'order_number' => 4]);

        $q3 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Di bagian mana metadata halaman diletakkan?', 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q3->id, 'option_text' => '<body>', 'is_correct' => false, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q3->id, 'option_text' => '<footer>', 'is_correct' => false, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q3->id, 'option_text' => '<head>', 'is_correct' => true, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q3->id, 'option_text' => '<meta>', 'is_correct' => false, 'order_number' => 4]);

        // Chapter 2: CSS
        $ch2 = Chapter::create(['course_id' => $course->id, 'title' => 'Dasar CSS', 'order_number' => 2]);

        $l4 = Lesson::create(['chapter_id' => $ch2->id, 'title' => 'Pengenalan CSS', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l4->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "CSS (Cascading Style Sheets) adalah bahasa yang digunakan untuk mendesain tampilan halaman web. Jika HTML adalah kerangka, maka CSS adalah pakaiannya.\n\nDengan CSS Anda bisa mengatur:\n- Warna teks dan latar belakang\n- Ukuran dan jenis font\n- Jarak antar elemen (margin dan padding)\n- Tata letak halaman (layout)\n- Animasi dan transisi\n\nCSS dapat dituliskan dengan 3 cara:\n1. Inline: langsung di atribut style elemen\n2. Internal: di dalam tag <style> pada <head>\n3. External: di file terpisah (.css) yang di-link ke HTML\n\nCara external adalah yang paling direkomendasikan karena memisahkan struktur (HTML) dari tampilan (CSS).",
        ]);

        $l5 = Lesson::create(['chapter_id' => $ch2->id, 'title' => 'Selector dan Properti', 'order_number' => 2]);
        LessonContent::create([
            'lesson_id' => $l5->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Selector CSS digunakan untuk memilih elemen HTML yang ingin di-style.\n\nJenis-jenis selector:\n- Element: h1, p, div (memilih semua elemen dengan tag tersebut)\n- Class: .nama-class (memilih elemen dengan class tertentu)\n- ID: #nama-id (memilih elemen dengan ID tertentu)\n- Kombinasi: div.container, ul > li\n\nContoh penggunaan:\n\nh1 {\n    color: #333;\n    font-size: 24px;\n}\n\n.highlight {\n    background-color: yellow;\n    padding: 5px;\n}\n\n#header {\n    background: #f0f0f0;\n    border-bottom: 1px solid #ddd;\n}\n\nPropertyi yang sering digunakan: color, background, font-size, margin, padding, border, display, width, height, dan position.",
        ]);

        // Chapter 3: JavaScript Dasar
        $ch3 = Chapter::create(['course_id' => $course->id, 'title' => 'JavaScript Dasar', 'order_number' => 3]);

        $l6 = Lesson::create(['chapter_id' => $ch3->id, 'title' => 'Mengenal JavaScript', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l6->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "JavaScript adalah bahasa pemrograman yang membuat halaman web menjadi interaktif. Bersama HTML dan CSS, JavaScript melengkapi tiga pilar utama pengembangan web.\n\nDengan JavaScript Anda bisa:\n- Merespons aksi pengguna (klik, hover, submit)\n- Mengubah konten HTML secara dinamis\n- Validasi form sebelum dikirim ke server\n- Membuat animasi dan efek visual\n- Berkomunikasi dengan server (AJAX/Fetch)\n\nJavaScript dijalankan di browser (client-side) sehingga tidak memerlukan server untuk berjalan. Namun dengan teknologi seperti Node.js, JavaScript juga bisa dijalankan di sisi server.",
        ]);
        LessonContent::create([
            'lesson_id' => $l6->id, 'content_type' => 'video', 'order_number' => 2,
            'video_url' => 'https://www.youtube.com/watch?v=W6NZfCO5SIk',
        ]);

        $l7 = Lesson::create(['chapter_id' => $ch3->id, 'title' => 'Variabel dan Tipe Data', 'order_number' => 2]);
        LessonContent::create([
            'lesson_id' => $l7->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Variabel adalah tempat menyimpan data. Dalam JavaScript modern, gunakan let dan const.\n\nlet — untuk variabel yang nilainya bisa berubah\nconst — untuk variabel yang nilainya tetap\n\nContoh:\nlet nama = \"Budi\";\nconst umur = 25;\nlet aktif = true;\n\nTipe data di JavaScript:\n- String: teks, diapit tanda kutip (\"hello\" atau 'hello')\n- Number: angka (42, 3.14)\n- Boolean: true atau false\n- Null: nilai kosong yang disengaja\n- Undefined: variabel yang belum diberi nilai\n- Array: kumpulan data ([1, 2, 3])\n- Object: kumpulan key-value ({nama: \"Budi\", umur: 25})\n\nJavaScript bersifat dynamically typed — tipe data variabel ditentukan saat runtime, bukan saat deklarasi.",
        ]);
    }

    private function createChaptersForPython(Course $course): void
    {
        if ($course->chapters()->exists()) return;

        $ch1 = Chapter::create(['course_id' => $course->id, 'title' => 'Memulai dengan Python', 'order_number' => 1]);

        $l1 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Instalasi Python', 'order_number' => 1, 'is_preview' => true]);
        LessonContent::create([
            'lesson_id' => $l1->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Python adalah bahasa pemrograman yang terkenal karena sintaksnya yang bersih dan mudah dibaca. Python banyak digunakan dalam pengembangan web, data science, machine learning, otomasi, dan banyak lagi.\n\nLangkah instalasi Python:\n\n1. Kunjungi python.org/downloads\n2. Unduh installer untuk sistem operasi Anda\n3. Jalankan installer, pastikan centang 'Add Python to PATH'\n4. Buka terminal/command prompt\n5. Ketik: python --version\n6. Jika muncul versi Python, instalasi berhasil\n\nUntuk editor kode, disarankan menggunakan Visual Studio Code yang ringan dan memiliki banyak ekstensi Python.",
        ]);

        $l2 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Hello World di Python', 'order_number' => 2]);
        LessonContent::create([
            'lesson_id' => $l2->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Program pertama yang biasanya ditulis saat belajar bahasa baru adalah Hello World.\n\nDi Python, cukup satu baris:\n\nprint(\"Halo Dunia!\")\n\nBandingkan dengan Java yang membutuhkan class dan method, Python jauh lebih ringkas. Ini yang membuat Python sangat cocok untuk pemula.\n\nFungsi print() digunakan untuk menampilkan output ke layar. Anda bisa mencetak teks, angka, atau hasil operasi:\n\nprint(\"Nama saya Python\")\nprint(42)\nprint(10 + 5)\nprint(\"Umur saya\", 25, \"tahun\")\n\nPython menggunakan indentasi (spasi di awal baris) untuk menentukan blok kode, bukan kurung kurawal seperti bahasa lain.",
        ]);

        $ch2 = Chapter::create(['course_id' => $course->id, 'title' => 'Variabel dan Tipe Data Python', 'order_number' => 2]);

        $l3 = Lesson::create(['chapter_id' => $ch2->id, 'title' => 'Tipe Data Dasar', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l3->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Python memiliki beberapa tipe data bawaan:\n\nint — bilangan bulat: 42, -7, 0\nfloat — bilangan desimal: 3.14, -0.5\nstr — string/teks: \"halo\", 'dunia'\nbool — boolean: True, False\nlist — daftar: [1, 2, 3]\ndict — dictionary: {\"kunci\": \"nilai\"}\ntuple — tuple: (1, 2, 3)\nset — himpunan: {1, 2, 3}\n\nPython bersifat dynamically typed:\nnama = \"Budi\"    # Python otomatis tahu ini string\numur = 25        # Python tahu ini integer\ntinggi = 170.5   # Python tahu ini float\n\nUntuk mengecek tipe data, gunakan fungsi type():\nprint(type(nama))   # <class 'str'>\nprint(type(umur))   # <class 'int'>",
        ]);

        // Quiz
        $quiz = Quiz::create(['lesson_id' => $l3->id, 'title' => 'Kuis: Dasar Python', 'passing_score' => 60]);

        $q1 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Fungsi apa yang digunakan untuk menampilkan output di Python?', 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'echo()', 'is_correct' => false, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'print()', 'is_correct' => true, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'console.log()', 'is_correct' => false, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => 'write()', 'is_correct' => false, 'order_number' => 4]);

        $q2 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Tipe data apa yang dihasilkan oleh 3.14 di Python?', 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => 'int', 'is_correct' => false, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => 'double', 'is_correct' => false, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => 'float', 'is_correct' => true, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => 'decimal', 'is_correct' => false, 'order_number' => 4]);

        $ch3 = Chapter::create(['course_id' => $course->id, 'title' => 'Kontrol Alur Program', 'order_number' => 3]);

        $l4 = Lesson::create(['chapter_id' => $ch3->id, 'title' => 'Percabangan If-Else', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l4->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Percabangan digunakan untuk membuat keputusan dalam program. Python menggunakan if, elif, dan else.\n\nSintaks dasar:\n\nif kondisi:\n    # kode jika kondisi benar\nelif kondisi_lain:\n    # kode jika kondisi_lain benar\nelse:\n    # kode jika semua kondisi salah\n\nContoh:\n\nnilai = 85\n\nif nilai >= 90:\n    grade = \"A\"\nelif nilai >= 80:\n    grade = \"B\"\nelif nilai >= 70:\n    grade = \"C\"\nelse:\n    grade = \"D\"\n\nprint(f\"Grade Anda: {grade}\")\n\nOperator perbandingan:\n== sama dengan\n!= tidak sama dengan\n> lebih besar\n< lebih kecil\n>= lebih besar atau sama\n<= lebih kecil atau sama\n\nPerhatikan bahwa Python menggunakan indentasi (biasanya 4 spasi) untuk menentukan blok kode.",
        ]);
    }

    private function createChaptersForNetworking(Course $course): void
    {
        if ($course->chapters()->exists()) return;

        $ch1 = Chapter::create(['course_id' => $course->id, 'title' => 'Pengantar Jaringan Komputer', 'order_number' => 1]);

        $l1 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Apa Itu Jaringan Komputer?', 'order_number' => 1, 'is_preview' => true]);
        LessonContent::create([
            'lesson_id' => $l1->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Jaringan komputer adalah sekumpulan perangkat yang saling terhubung untuk berbagi sumber daya dan berkomunikasi. Dari mengirim email hingga streaming video, semua bergantung pada jaringan.\n\nJenis jaringan berdasarkan cakupan:\n- PAN (Personal Area Network): jangkauan sangat kecil, contoh: Bluetooth\n- LAN (Local Area Network): satu gedung atau area kecil\n- MAN (Metropolitan Area Network): satu kota\n- WAN (Wide Area Network): antar kota atau negara\n- Internet: jaringan global yang menghubungkan seluruh dunia\n\nKomponen dasar jaringan:\n- End device: komputer, smartphone, printer\n- Perangkat jaringan: router, switch, access point\n- Media transmisi: kabel (UTP, fiber optic) dan nirkabel (Wi-Fi)\n- Protokol: aturan komunikasi (TCP/IP, HTTP, DNS)",
        ]);

        $l2 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Model OSI Layer', 'order_number' => 2]);
        LessonContent::create([
            'lesson_id' => $l2->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Model OSI (Open Systems Interconnection) adalah model referensi yang membagi komunikasi jaringan menjadi 7 lapisan:\n\n7. Application — antarmuka pengguna (HTTP, FTP, SMTP, DNS)\n6. Presentation — format data, enkripsi (SSL/TLS, JPEG, ASCII)\n5. Session — mengelola sesi komunikasi (NetBIOS, RPC)\n4. Transport — pengiriman data end-to-end (TCP, UDP)\n3. Network — routing dan pengalamatan logis (IP, ICMP, ARP)\n2. Data Link — pengalamatan fisik dan akses media (Ethernet, MAC)\n1. Physical — sinyal listrik/cahaya, kabel, konektor\n\nCara mudah mengingat (dari bawah):\n\"Please Do Not Throw Sausage Pizza Away\"\n\nData yang dikirim turun dari layer 7 ke layer 1 di pengirim (enkapsulasi), lalu naik dari layer 1 ke layer 7 di penerima (de-enkapsulasi). Setiap layer menambahkan header informasinya sendiri.",
        ]);

        $ch2 = Chapter::create(['course_id' => $course->id, 'title' => 'Protokol TCP/IP', 'order_number' => 2]);

        $l3 = Lesson::create(['chapter_id' => $ch2->id, 'title' => 'Pengalamatan IP', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l3->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "IP Address adalah alamat logis yang diberikan kepada setiap perangkat di jaringan. Ada dua versi:\n\nIPv4:\n- Format: 4 oktet, masing-masing 0-255 (contoh: 192.168.1.1)\n- Total: sekitar 4,3 miliar alamat\n- Kelas: A (1-126), B (128-191), C (192-223)\n\nIPv6:\n- Format: 8 grup heksadesimal (contoh: 2001:0db8:85a3::8a2e:0370:7334)\n- Total: 340 undecillion alamat\n- Dibuat karena IPv4 hampir habis\n\nIP Private (untuk jaringan lokal):\n- 10.0.0.0 - 10.255.255.255\n- 172.16.0.0 - 172.31.255.255\n- 192.168.0.0 - 192.168.255.255\n\nIP Public: alamat yang bisa diakses dari internet\n\nSubnet mask digunakan untuk menentukan mana bagian network dan mana bagian host dari sebuah alamat IP. Contoh subnet mask: 255.255.255.0 (/24)",
        ]);

        // Quiz for networking
        $quiz = Quiz::create(['lesson_id' => $l3->id, 'title' => 'Kuis: Pengalamatan IP', 'passing_score' => 60]);

        $q1 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Berapa jumlah oktet dalam alamat IPv4?', 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => '2', 'is_correct' => false, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => '4', 'is_correct' => true, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => '6', 'is_correct' => false, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q1->id, 'option_text' => '8', 'is_correct' => false, 'order_number' => 4]);

        $q2 = Question::create(['quiz_id' => $quiz->id, 'question_text' => 'Alamat IP mana yang termasuk IP Private?', 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '8.8.8.8', 'is_correct' => false, 'order_number' => 1]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '192.168.1.1', 'is_correct' => true, 'order_number' => 2]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '203.0.113.1', 'is_correct' => false, 'order_number' => 3]);
        QuestionOption::create(['question_id' => $q2->id, 'option_text' => '1.1.1.1', 'is_correct' => false, 'order_number' => 4]);

        $ch3 = Chapter::create(['course_id' => $course->id, 'title' => 'Perangkat Jaringan', 'order_number' => 3]);

        $l4 = Lesson::create(['chapter_id' => $ch3->id, 'title' => 'Router, Switch, dan Hub', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l4->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Perangkat jaringan memiliki fungsi yang berbeda-beda:\n\nHub:\n- Perangkat paling sederhana\n- Mengirim data ke semua port (broadcast)\n- Tidak cerdas, banyak collision\n- Jarang digunakan saat ini\n\nSwitch:\n- Lebih cerdas dari hub\n- Mengirim data ke port tujuan spesifik berdasarkan MAC address\n- Bekerja di layer 2 (Data Link)\n- Mengurangi collision\n- Managed switch memiliki fitur tambahan (VLAN, QoS)\n\nRouter:\n- Menghubungkan jaringan yang berbeda\n- Menentukan jalur terbaik untuk pengiriman data (routing)\n- Bekerja di layer 3 (Network)\n- Menggunakan IP address untuk routing\n- Contoh: menghubungkan LAN ke internet\n\nAccess Point:\n- Menyediakan koneksi nirkabel (Wi-Fi)\n- Menjembatani jaringan kabel dan nirkabel\n- Biasanya terhubung ke switch melalui kabel",
        ]);
    }

    private function createChaptersForLinux(Course $course): void
    {
        if ($course->chapters()->exists()) return;

        $ch1 = Chapter::create(['course_id' => $course->id, 'title' => 'Pengenalan Linux', 'order_number' => 1]);

        $l1 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Mengapa Linux?', 'order_number' => 1, 'is_preview' => true]);
        LessonContent::create([
            'lesson_id' => $l1->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Linux adalah sistem operasi open-source yang menjadi tulang punggung internet modern. Lebih dari 90% server di dunia menjalankan Linux.\n\nAlasan menggunakan Linux di server:\n- Gratis dan open-source\n- Stabil dan handal (uptime sangat tinggi)\n- Keamanan yang kuat\n- Efisien dalam penggunaan resource\n- Komunitas besar dan dukungan luas\n- Fleksibel dan dapat dikustomisasi\n\nDistribusi Linux populer untuk server:\n- Ubuntu Server: mudah dipelajari, komunitas besar\n- CentOS / Rocky Linux: stabil, banyak dipakai enterprise\n- Debian: sangat stabil, basis dari Ubuntu\n- RHEL (Red Hat): enterprise-grade dengan dukungan berbayar\n\nDi kursus ini, kita akan menggunakan Ubuntu Server sebagai acuan karena memiliki dokumentasi yang lengkap dan mudah dipahami pemula.",
        ]);

        $l2 = Lesson::create(['chapter_id' => $ch1->id, 'title' => 'Perintah Dasar Terminal', 'order_number' => 2]);
        LessonContent::create([
            'lesson_id' => $l2->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Terminal adalah antarmuka teks untuk berinteraksi dengan Linux. Berikut perintah-perintah dasar yang wajib dikuasai:\n\nNavigasi:\npwd — menampilkan direktori saat ini\nls — menampilkan isi direktori\nls -la — menampilkan detail termasuk file tersembunyi\ncd /path — pindah direktori\ncd .. — naik satu level\ncd ~ — ke home directory\n\nManajemen file:\nmkdir nama — membuat folder\ntouch file.txt — membuat file kosong\ncp sumber tujuan — menyalin file\nmv sumber tujuan — memindahkan/rename file\nrm file — menghapus file\nrm -rf folder — menghapus folder beserta isinya\n\nMelihat isi file:\ncat file — menampilkan seluruh isi\nless file — menampilkan dengan scrolling\nhead -n 10 file — 10 baris pertama\ntail -n 10 file — 10 baris terakhir\n\nInformasi sistem:\nuname -a — info kernel\ndf -h — penggunaan disk\nfree -h — penggunaan memori\ntop — proses yang berjalan",
        ]);

        $ch2 = Chapter::create(['course_id' => $course->id, 'title' => 'Manajemen User dan Permission', 'order_number' => 2]);

        $l3 = Lesson::create(['chapter_id' => $ch2->id, 'title' => 'User dan Group', 'order_number' => 1]);
        LessonContent::create([
            'lesson_id' => $l3->id, 'content_type' => 'text', 'order_number' => 1,
            'body_text' => "Linux adalah sistem multi-user. Setiap user memiliki identitas dan hak akses yang terpisah.\n\nManajemen user:\nsudo adduser nama — membuat user baru\nsudo deluser nama — menghapus user\nsudo passwd nama — mengubah password user\nwhoami — melihat user saat ini\nid — melihat UID, GID, dan groups\n\nManajemen group:\nsudo groupadd namagroup — membuat group\nsudo usermod -aG group user — menambah user ke group\ngroups nama — melihat group user\n\nFile permission menggunakan format: rwxrwxrwx\nr (read) = 4\nw (write) = 2\nx (execute) = 1\n\nContoh: chmod 755 file.sh\nOwner: rwx (7) — baca, tulis, eksekusi\nGroup: r-x (5) — baca, eksekusi\nOther: r-x (5) — baca, eksekusi\n\nMengubah kepemilikan:\nchown user:group file — ubah owner dan group\nchown -R user:group folder — rekursif untuk folder",
        ]);
    }
}
