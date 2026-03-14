<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $defaultMenus = [
            ['name' => 'Dashboard Analitik', 'route' => 'admin.dashboard', 'icon' => 'Dashboard', 'order' => 1],
            ['name' => 'Manajemen Tugas Pribadi', 'route' => 'tasks.index', 'icon' => 'Tugas', 'order' => 2],
            ['name' => 'Manajemen Pengguna', 'route' => 'admin.users', 'icon' => 'Pengguna', 'order' => 3],
            ['name' => 'Manajemen Keuangan', 'route' => 'admin.transactions', 'icon' => 'Keuangan', 'order' => 4],
            ['name' => 'Recycle Bin', 'route' => 'admin.trash', 'icon' => 'Trash', 'order' => 5],
            ['name' => 'Pengaturan Global', 'route' => 'admin.settings', 'icon' => 'Setting', 'order' => 6],
            ['name' => 'Hak Akses Role', 'route' => 'admin.roles', 'icon' => 'Role', 'order' => 7],
            ['name' => 'Database & Backup', 'route' => 'admin.database', 'icon' => 'Database', 'order' => 8],
        ];

        foreach ($defaultMenus as $menuData) {
            $menu = Menu::firstWhere('route', $menuData['route']);

            if (!$menu) {
                $menu = Menu::create($menuData);
                DB::table('role_menu')->insertOrIgnore(['role' => 'superadmin', 'menu_id' => $menu->id]);
            }
        }

        $roles = ['superadmin', 'admin', 'manager', 'user'];
        $menus = Menu::orderBy('order')->get();
        $roleMenus = DB::table('role_menu')
            ->get()
            ->groupBy('role')
            ->map(function ($items) {
                return $items->pluck('menu_id')->toArray();
            })
            ->toArray();

        return view('admin.roles', compact('roles', 'menus', 'roleMenus'));
    }

    public function update(Request $request)
    {
        $permissions = $request->input('permissions', []);

        DB::table('role_menu')->truncate();

        $inserts = [];
        foreach ($permissions as $role => $menus) {
            foreach ($menus as $menuId => $value) {
                $inserts[] = [
                    'role' => $role,
                    'menu_id' => $menuId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if ($inserts !== []) {
            DB::table('role_menu')->insert($inserts);
        }

        return back()->with('success', 'Hak akses berhasil diperbarui!');
    }
}
