<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        $kuliah = Category::create([
            'user_id' => $user->id,
            'name' => 'Kuliah',
            'description' => 'Tugas perkuliahan, praktikum, laporan, dan proyek mata kuliah.',
        ]);

        $pekerjaan = Category::create([
            'user_id' => $user->id,
            'name' => 'Pekerjaan',
            'description' => 'Tugas proyek lepas, administrasi, dan rapat kerja.',
        ]);

        $pribadi = Category::create([
            'user_id' => $user->id,
            'name' => 'Pribadi',
            'description' => 'Agenda harian, target belajar mandiri, dan urusan pribadi.',
        ]);

        Category::create([
            'user_id' => $user->id,
            'name' => 'Lainnya',
            'description' => 'Catatan tugas umum di luar kategori utama.',
        ]);

        Task::create([
            'user_id' => $user->id,
            'category_id' => $kuliah->id,
            'title' => 'Menyusun Laporan Proyek Perangkat Lunak',
            'description' => 'Melengkapi BAB 1 sampai BAB 3 dokumentasi sistem Personal Task Manager.',
            'priority' => 'tinggi',
            'start_date' => now()->subDays(2)->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'status' => 'sedang_dikerjakan',
            'completed_at' => null,
        ]);

        Task::create([
            'user_id' => $user->id,
            'category_id' => $kuliah->id,
            'title' => 'Persiapan Presentasi Demo Aplikasi',
            'description' => 'Menyiapkan skenario uji coba CRUD tugas, kategori, dan filter pencarian.',
            'priority' => 'tinggi',
            'start_date' => now()->toDateString(),
            'due_date' => now()->addDays(4)->toDateString(),
            'status' => 'belum_dikerjakan',
            'completed_at' => null,
        ]);

        Task::create([
            'user_id' => $user->id,
            'category_id' => $pekerjaan->id,
            'title' => 'Revisi Halaman Landing Page Klien',
            'description' => 'Memperbaiki tampilan responsif bagian kontak pada layar ponsel.',
            'priority' => 'sedang',
            'start_date' => now()->subDays(1)->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'status' => 'belum_dikerjakan',
            'completed_at' => null,
        ]);

        Task::create([
            'user_id' => $user->id,
            'category_id' => $pribadi->id,
            'title' => 'Merapikan Struktur Folder Laptop',
            'description' => 'Mengelompokkan dokumen kuliah semester ini ke dalam folder terpisah.',
            'priority' => 'rendah',
            'start_date' => now()->subDays(5)->toDateString(),
            'due_date' => now()->subDays(1)->toDateString(),
            'status' => 'selesai',
            'completed_at' => now()->subDay(),
        ]);
    }
}