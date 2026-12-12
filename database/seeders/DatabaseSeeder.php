<?php

namespace Database\Seeders;

use App\Models\Seminar;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@seminar.test'],
            ['name' => 'Admin Sistem', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'panitia@seminar.test'],
            ['name' => 'Panitia Acara', 'password' => Hash::make('password123'), 'role' => 'panitia']
        );

        User::updateOrCreate(
            ['email' => 'peserta@seminar.test'],
            ['name' => 'Peserta Contoh', 'password' => Hash::make('password123'), 'role' => 'peserta']
        );

        Seminar::create([
            'judul' => 'Workshop Laravel & REST API',
            'deskripsi' => 'Belajar membangun aplikasi web modern dengan Laravel.',
            'pemateri' => 'Budi Santoso, M.Kom.',
            'tanggal' => '2026-12-10',
            'lokasi_atau_link' => 'https://meet.google.com/contoh-link',
            'kuota' => 50,
        ]);
    }
}