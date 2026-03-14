<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Menu;
use App\Models\Setting;
use App\Models\Task;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $superadmin = User::updateOrCreate(
            ['email' => 'admin@taskflow.test'],
            [
                'name' => 'Super Admin TaskFlow',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
                'email_verified_at' => $now,
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'alya@taskflow.test'],
            [
                'name' => 'Alya Nabila',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => $now,
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => 'manager@taskflow.test'],
            [
                'name' => 'Rizky Pratama',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'email_verified_at' => $now,
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin.operasional@taskflow.test'],
            [
                'name' => 'Nadia Putri',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => $now,
            ]
        );

        Setting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'TaskFlow',
                'address' => 'Jl. Pendidikan No. 10, Jakarta',
                'manager' => 'Rizky Pratama',
                'contact_info' => 'taskflow@example.com | 0812-3456-7890',
                'discord_webhook_url' => null,
            ]
        );

        $menus = [
            ['name' => 'Dashboard Analitik', 'route' => 'admin.dashboard', 'icon' => 'Dashboard', 'order' => 1],
            ['name' => 'Manajemen Tugas Pribadi', 'route' => 'tasks.index', 'icon' => 'Tugas', 'order' => 2],
            ['name' => 'Manajemen Pengguna', 'route' => 'admin.users', 'icon' => 'Pengguna', 'order' => 3],
            ['name' => 'Manajemen Keuangan', 'route' => 'admin.transactions', 'icon' => 'Keuangan', 'order' => 4],
            ['name' => 'Recycle Bin', 'route' => 'admin.trash', 'icon' => 'Trash', 'order' => 5],
            ['name' => 'Pengaturan Global', 'route' => 'admin.settings', 'icon' => 'Setting', 'order' => 6],
            ['name' => 'Hak Akses Role', 'route' => 'admin.roles', 'icon' => 'Role', 'order' => 7],
            ['name' => 'Database & Backup', 'route' => 'admin.database', 'icon' => 'Database', 'order' => 8],
        ];

        $menuIdsByRoute = [];
        foreach ($menus as $menuData) {
            $menu = Menu::updateOrCreate(
                ['route' => $menuData['route']],
                $menuData
            );

            $menuIdsByRoute[$menu->route] = $menu->id;
        }

        DB::table('role_menu')->truncate();

        $rolePermissions = [
            'superadmin' => array_values($menuIdsByRoute),
            'admin' => [
                $menuIdsByRoute['admin.dashboard'],
                $menuIdsByRoute['admin.users'],
                $menuIdsByRoute['admin.transactions'],
            ],
            'manager' => [
                $menuIdsByRoute['admin.dashboard'],
                $menuIdsByRoute['admin.transactions'],
            ],
            'user' => [
                $menuIdsByRoute['tasks.index'],
            ],
        ];

        foreach ($rolePermissions as $role => $menuIds) {
            foreach ($menuIds as $menuId) {
                DB::table('role_menu')->insert([
                    'role' => $role,
                    'menu_id' => $menuId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        Comment::query()->delete();
        Task::query()->delete();
        Transaction::query()->delete();

        $taskData = [
            [
                'title' => 'Menyusun jadwal presentasi kelompok',
                'description' => 'Membagi materi presentasi aplikasi TaskFlow untuk anggota kelompok dan memastikan setiap anggota mendapat bagian.',
                'priority' => 'tinggi',
                'category' => 'belajar',
                'deadline' => $now->copy()->addDays(1)->toDateString(),
                'completed' => false,
                'is_pinned' => true,
            ],
            [
                'title' => 'Membuat desain wireframe dashboard',
                'description' => 'Menyiapkan rancangan tampilan dashboard utama agar statistik tugas lebih mudah dibaca.',
                'priority' => 'tinggi',
                'category' => 'kerja',
                'deadline' => $now->copy()->addDays(2)->toDateString(),
                'completed' => false,
                'is_pinned' => true,
            ],
            [
                'title' => 'Belajar validasi form Laravel',
                'description' => 'Mempelajari validasi request untuk input judul, kategori, prioritas, dan deadline pada fitur tugas.',
                'priority' => 'sedang',
                'category' => 'belajar',
                'deadline' => $now->copy()->addDays(3)->toDateString(),
                'completed' => false,
                'is_pinned' => false,
            ],
            [
                'title' => 'Review catatan progress tugas',
                'description' => 'Memeriksa komentar progres pada setiap tugas yang sedang berjalan.',
                'priority' => 'sedang',
                'category' => 'kerja',
                'deadline' => $now->copy()->toDateString(),
                'completed' => false,
                'is_pinned' => false,
            ],
            [
                'title' => 'Merapikan laporan Bab 1 sampai Bab 5',
                'description' => 'Menyesuaikan isi laporan sekolah dengan fitur asli aplikasi TaskFlow.',
                'priority' => 'tinggi',
                'category' => 'belajar',
                'deadline' => $now->copy()->addDays(4)->toDateString(),
                'completed' => false,
                'is_pinned' => false,
            ],
            [
                'title' => 'Membeli paket internet bulanan',
                'description' => 'Kebutuhan pribadi agar akses internet tetap tersedia untuk mengerjakan tugas daring.',
                'priority' => 'rendah',
                'category' => 'pribadi',
                'deadline' => $now->copy()->subDays(1)->toDateString(),
                'completed' => false,
                'is_pinned' => false,
            ],
            [
                'title' => 'Mengarsipkan tugas yang sudah selesai',
                'description' => 'Menandai tugas lama yang sudah tuntas agar daftar tugas aktif lebih rapi.',
                'priority' => 'rendah',
                'category' => 'lainnya',
                'deadline' => $now->copy()->subDays(4)->toDateString(),
                'completed' => true,
                'is_pinned' => false,
            ],
            [
                'title' => 'Update profil pengguna',
                'description' => 'Mengubah nama profil dan kata sandi untuk menjaga keamanan akun.',
                'priority' => 'sedang',
                'category' => 'pribadi',
                'deadline' => $now->copy()->addDays(5)->toDateString(),
                'completed' => true,
                'is_pinned' => false,
            ],
            [
                'title' => 'Uji fitur filter prioritas',
                'description' => 'Menguji pencarian tugas berdasarkan status, kategori, dan prioritas.',
                'priority' => 'sedang',
                'category' => 'kerja',
                'deadline' => $now->copy()->addDays(6)->toDateString(),
                'completed' => false,
                'is_pinned' => false,
            ],
            [
                'title' => 'Backup database mingguan',
                'description' => 'Menjalankan backup data agar data tugas dan transaksi tetap aman.',
                'priority' => 'tinggi',
                'category' => 'lainnya',
                'deadline' => $now->copy()->addDays(7)->toDateString(),
                'completed' => false,
                'is_pinned' => true,
            ],
        ];

        $createdTasks = [];
        foreach ($taskData as $index => $data) {
            $createdTasks[] = Task::create([
                'user_id' => $user->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $data['priority'],
                'category' => $data['category'],
                'deadline' => $data['deadline'],
                'completed' => $data['completed'],
                'is_pinned' => $data['is_pinned'],
                'created_by' => $superadmin->id,
                'updated_by' => $superadmin->id,
                'created_at' => $now->copy()->subDays(10 - $index),
                'updated_at' => $now->copy()->subDays(max(0, 9 - $index)),
            ]);
        }

        $comments = [
            [$createdTasks[0], 'Outline presentasi sudah dibagi ke tiga anggota.'],
            [$createdTasks[1], 'Bagian statistik dan progress bar sudah masuk ke wireframe.'],
            [$createdTasks[3], 'Dua tugas masih menunggu revisi deskripsi.'],
            [$createdTasks[4], 'Bab pendahuluan dan landasan teori sudah diperiksa ulang.'],
            [$createdTasks[8], 'Filter kategori dan status berjalan dengan baik saat pengujian.'],
            [$createdTasks[9], 'Backup dijadwalkan setiap akhir pekan oleh admin.'],
        ];

        foreach ($comments as [$task, $content]) {
            Comment::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'content' => $content,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $transactions = [
            ['description' => 'Pembelian domain taskflow.test', 'amount' => 150000, 'type' => 'expense', 'date' => $now->copy()->subDays(12)->toDateString()],
            ['description' => 'Biaya hosting bulanan', 'amount' => 250000, 'type' => 'expense', 'date' => $now->copy()->subDays(10)->toDateString()],
            ['description' => 'Kas tim pengembangan', 'amount' => 500000, 'type' => 'income', 'date' => $now->copy()->subDays(9)->toDateString()],
            ['description' => 'Pencetakan dokumentasi laporan', 'amount' => 85000, 'type' => 'expense', 'date' => $now->copy()->subDays(3)->toDateString()],
            ['description' => 'Dana presentasi proyek', 'amount' => 300000, 'type' => 'income', 'date' => $now->copy()->subDays(1)->toDateString()],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction + ['created_by' => $admin->id]);
        }
    }
}
