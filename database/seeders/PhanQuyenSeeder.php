<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PhanQuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Xóa cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Tạo danh sách các permissions
        $permissions = [
            'quan-tri-nguoi-dung',
            'quan-tri-chi-nhanh',
            'xem-dong-tien-toan-quoc',
            'duyet-lenh-chuyen-tien',
            'xem-dong-tien-chi-nhanh',
            'phe-duyet-lenh-chi-nhanh',
            'tao-de-xuat-dieu-chuyen',
            'lap-lenh-nap-rut',
            'kiem-toan-giao-dich',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Tạo 5 Roles
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'Quản trị hệ thống']);
        $roleTreasury = Role::firstOrCreate(['name' => 'Giám đốc nguồn vốn']);
        $roleBranchManager = Role::firstOrCreate(['name' => 'Giám đốc chi nhánh']);
        $roleTeller = Role::firstOrCreate(['name' => 'Giao dịch viên - Thủ quỹ']);
        $roleAuditor = Role::firstOrCreate(['name' => 'Kiểm soát viên - Thanh tra']);

        // 3. Gắn permissions cho Roles
        // Super Admin có tất cả quyền
        $roleSuperAdmin->givePermissionTo(Permission::all());

        // Headquarters Treasury
        $roleTreasury->givePermissionTo([
            'xem-dong-tien-toan-quoc',
            'duyet-lenh-chuyen-tien',
        ]);

        // Branch Manager
        $roleBranchManager->givePermissionTo([
            'xem-dong-tien-chi-nhanh',
            'phe-duyet-lenh-chi-nhanh',
        ]);

        // Teller / Cashier
        $roleTeller->givePermissionTo([
            'tao-de-xuat-dieu-chuyen',
            'lap-lenh-nap-rut',
        ]);

        // Auditor (Read only)
        $roleAuditor->givePermissionTo([
            'kiem-toan-giao-dich',
            'xem-dong-tien-toan-quoc',
            'xem-dong-tien-chi-nhanh',
        ]);

        // 4. Tạo 5 tài khoản mẫu và gán Role
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@bank.local',
                'role' => 'Quản trị hệ thống'
            ],
            [
                'name' => 'GD Nguồn Vốn',
                'email' => 'treasury@bank.local',
                'role' => 'Giám đốc nguồn vốn'
            ],
            [
                'name' => 'GD Chi Nhánh',
                'email' => 'manager@bank.local',
                'role' => 'Giám đốc chi nhánh'
            ],
            [
                'name' => 'Giao Dịch Viên',
                'email' => 'teller@bank.local',
                'role' => 'Giao dịch viên - Thủ quỹ'
            ],
            [
                'name' => 'Thanh Tra',
                'email' => 'auditor@bank.local',
                'role' => 'Kiểm soát viên - Thanh tra'
            ],
            [
                'name' => 'Tài Khoản Chung',
                'email' => 'shared@bank.local',
                'role' => [
                    'Giám đốc nguồn vốn',
                    'Giám đốc chi nhánh',
                    'Giao dịch viên - Thủ quỹ',
                    'Kiểm soát viên - Thanh tra'
                ]
            ]
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('12345678'),
                ]
            );
            
            if (is_array($userData['role'])) {
                foreach ($userData['role'] as $role) {
                    $user->assignRole($role);
                }
            } else {
                $user->assignRole($userData['role']);
            }
        }
    }
}
