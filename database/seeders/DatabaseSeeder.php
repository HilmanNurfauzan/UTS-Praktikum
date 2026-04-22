<?php

namespace Database\Seeders;

use App\Models\User;   
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Alice',
                'email' => 'alice@example.com',
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Bob',
                'email' => 'bob@example.com',
                'password' => bcrypt('password123'),

            ],
            [
                'name' => 'Charlie',
                'email' => 'charlie@example.com',
                'password' => bcrypt('password123'),

            ]
        ]);

        DB::table('products')->insert([
            'user_id' => 1,
            'nama_produk' => 'Meja Kayu',
            'kode_produk' => 'PROD001',
            'stok' => 100,
            'harga' => 50000.00,
        ],
        [
            'user_id' => 2,
            'nama_produk' => 'Kursi Plastik',
            'kode_produk' => 'PROD002',
            'stok' => 50,
            'harga' => 75000.00,
        ],
        [
            'user_id' => 3,
            'nama_produk' => 'Lemari Besi',
            'kode_produk' => 'PROD003',
            'stok' => 200,
            'harga' => 25000.00,
        ]);
    }
}
