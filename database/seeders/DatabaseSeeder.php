<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call PenggunaSeeder
        $this->call([
            PenggunaSeeder::class,
        ]);

        // Create users
        $user1 = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $user2 = User::factory()->create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ]);

        // Create tools
        $toolsData = [
            [
                'name' => 'Bor Listrik Makita',
                'description' => 'Mesin bor berkualitas tinggi dengan kecepatan variabel, cocok untuk berbagai kebutuhan pengeboran',
                'category' => 'Power Tools',
                'code' => 'DRL-001',
                'quantity' => 3,
                'available_quantity' => 2,
                'condition' => 'good',
            ],
            [
                'name' => 'Gergaji Tangan Profesional',
                'description' => 'Gergaji tangan dengan desain ergonomis untuk pemotongan kayu dan material lainnya',
                'category' => 'Hand Tools',
                'code' => 'SAW-001',
                'quantity' => 5,
                'available_quantity' => 4,
                'condition' => 'good',
            ],
            [
                'name' => 'Obeng Set 24 Pcs',
                'description' => 'Set obeng lengkap dengan berbagai ukuran dan tipe, cocok untuk pekerjaan konstruksi',
                'category' => 'Hand Tools',
                'code' => 'SCD-001',
                'quantity' => 10,
                'available_quantity' => 8,
                'condition' => 'good',
            ],
            [
                'name' => 'Multimeter Digital',
                'description' => 'Alat ukur listrik digital dengan presisi tinggi untuk pengukuran tegangan, arus, dan resistansi',
                'category' => 'Electrical Tools',
                'code' => 'MUL-001',
                'quantity' => 2,
                'available_quantity' => 1,
                'condition' => 'good',
            ],
            [
                'name' => 'Palu Besi 2 Kg',
                'description' => 'Palu besi berkualitas dengan pegangan kayu, ideal untuk pekerjaan berat',
                'category' => 'Hand Tools',
                'code' => 'HAM-001',
                'quantity' => 6,
                'available_quantity' => 5,
                'condition' => 'good',
            ],
            [
                'name' => 'Tangga Lipat Aluminium',
                'description' => 'Tangga lipat ringan dan tahan lama, mudah dibawa dan disimpan',
                'category' => 'Safety Equipment',
                'code' => 'LAD-001',
                'quantity' => 4,
                'available_quantity' => 3,
                'condition' => 'good',
            ],
            [
                'name' => 'Mata Gerinda Set 10 Pcs',
                'description' => 'Set mata gerinda dengan berbagai ukuran dan tipe untuk pekerjaan penggerindaan',
                'category' => 'Accessories',
                'code' => 'GRD-001',
                'quantity' => 15,
                'available_quantity' => 12,
                'condition' => 'good',
            ],
            [
                'name' => 'Kotak Alat Plastik Besar',
                'description' => 'Kotak penyimpanan alat dengan banyak kompartemen untuk organsiasi yang baik',
                'category' => 'Storage',
                'code' => 'BOX-001',
                'quantity' => 8,
                'available_quantity' => 6,
                'condition' => 'good',
            ],
        ];

        foreach ($toolsData as $tool) {
            Tool::create($tool);
        }

        // Create borrowing records
        $tools = Tool::all();
        
        Borrowing::create([
            'user_id' => $user1->id,
            'tool_id' => $tools[0]->id,
            'quantity' => 1,
            'borrow_date' => now()->subDays(5),
            'expected_return_date' => now()->addDays(2),
            'status' => 'borrowed',
        ]);

        Borrowing::create([
            'user_id' => $user2->id,
            'tool_id' => $tools[1]->id,
            'quantity' => 2,
            'borrow_date' => now()->subDays(10),
            'expected_return_date' => now()->subDays(2),
            'actual_return_date' => now()->subDays(1),
            'status' => 'returned',
        ]);

        Borrowing::create([
            'user_id' => $user1->id,
            'tool_id' => $tools[2]->id,
            'quantity' => 1,
            'borrow_date' => now()->subDays(3),
            'expected_return_date' => now()->addDays(4),
            'status' => 'borrowed',
        ]);
    }
}
