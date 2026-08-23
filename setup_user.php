<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'manager@bank.local')->first();
if ($user) $user->delete();

$oldUser = User::where('email', 'branch.manager@bank.local')->first();
if ($oldUser) $oldUser->delete();

$newUser = User::create([
    'name' => 'Giám đốc Chi nhánh',
    'email' => 'branch.manager@bank.local',
    'password' => Hash::make('12345678')
]);
$newUser->assignRole('Giám đốc chi nhánh');

echo "DONE";
