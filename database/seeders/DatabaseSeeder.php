<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

    public function run(): void
    {
        // Atur di .env: ADMIN_EMAIL, ADMIN_PASSWORD
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            ['name' => 'Admin', 'password' => Hash::make(env('ADMIN_PASSWORD', 'password'))]
        );

        foreach ([
            ['BCA', 'Semua yang ada di rekening BCA'],
            ['DANA', 'Semua yang ada di rekening DANA'],
            ['Cash', 'Semua yang ada di Cash'],
        ] as [$name, $desc]) {
            Account::firstOrCreate(['name' => $name], ['descriptions' => $desc]);
        }

        foreach ([
            ['Kebutuhan Rumah Tangga', 'pengeluaran', 'Semua keperluan seperti baju, alat elektronik dan barang-barang lainnya'],
            ['Dapur', 'pengeluaran', 'Semua kebutuhan dapur termasuk alat-alatnya'],
            ['Jajan Barudak', 'pengeluaran', 'Semua jajan barudak termasuk ibunya, kecuali jajan di sekolah'],
            ['Transportasi', 'pengeluaran', 'Bensin dan biaya bepergian lainnya'],
            ['Tagihan Bulanan', 'pengeluaran', 'Listrik, pulsa dan tagihan bulanan lainnya'],
            ['Istri', 'pengeluaran', 'Semua pengeluaran istri, jajan dan lain sebagainya'],
            ['Suami', 'pengeluaran', 'Rokok, kopi, makan di luar ketika kerja dan lainnya'],
            ['Pendidikan', 'pengeluaran', 'Biaya pendidikan anak-anak, pembayaran sekolah, uang jajan dan lainnya'],
            ['Lainnya', 'pengeluaran', 'Segala pengeluaran yang tidak terduga'],
            ['Gaji', 'pemasukan', 'Pemasukan rutin tiap bulan atau gaji tetap'],
            ['Luar Gaji', 'pemasukan', 'Pendapatan di luar gaji apapun itu'],
            ['Pindah', 'pindah', 'Perpindahan uang dari cash ke debit atau sebaliknya'],
        ] as [$name, $type, $desc]) {
            Category::firstOrCreate(['name' => $name, 'type' => $type], ['descriptions' => $desc]);
        }
    }
}
