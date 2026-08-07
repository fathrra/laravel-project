<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Pengenalan Laravel 13',
                'category' => 'TEKNOLOGI',
                'content' => "Laravel 13 adalah rilis terbaru dari framework PHP favorit.\n\nRilis ini membawa peningkatan performa, pagination default 25 per halaman, dan dukungan PHP 8.3+.\n\nYuk mulai belajar dan bangun aplikasi modern dengan Laravel!",
            ],
            [
                'title' => 'Tips Belajar Koding untuk Pemula',
                'category' => 'PENDIDIDKAN',
                'content' => "Belajar koding itu butuh konsistensi.\n\nMulailah dari hal kecil, pahami konsep dasarnya, lalu bangun proyek nyata.\n\nJangan takut salah — error adalah guru terbaik.",
            ],
            [
                'title' => 'Hidup Bersahaja di Pesantren',
                'category' => 'KESANTRIAN',
                'content' => "Hidup di pesantren mengajarkan kesederhanaan dan kedisiplinan.\n\nSemua kegiatan dimulai dengan doa dan diakhiri dengan syukur.\n\nPengalaman ini sangat berharga untuk bekal masa depan.",
            ],
            [
                'title' => 'Mengelola Keuangan dengan Bijak',
                'category' => 'EKONOMI',
                'content' => "Kunci keuangan sehat adalah mencatat pemasukan dan pengeluaran.\n\nAlokasikan dana untuk kebutuhan, tabungan, dan investasi.\n\nDisiplin adalah kunci utamanya.",
            ],
        ];

        foreach ($posts as $item) {
            $category = Category::where('name', $item['category'])->first();

            Post::create([
                'title' => $item['title'],
                'category_id' => $category?->id,
                'content' => $item['content'],
            ]);
        }
    }
}
