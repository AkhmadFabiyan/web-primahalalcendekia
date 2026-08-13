<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Spatie\Permission\Models\Role;
use App\Models\User;

$user = User::find('019fd459-8a0e-7194-99a1-7e05bcb3e675');
$userRole = $user->roles()->first();

$goodRole = Role::find(19);

if ($userRole && $goodRole) {
    echo "Copying permissions from good role to user's role...\n";
    $userRole->syncPermissions($goodRole->permissions);
    echo "Done copying!\n";
}
