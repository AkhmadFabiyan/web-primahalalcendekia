<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

$role = Role::findByName('Marketing');
echo "Role Marketing guard: " . $role->guard_name . "\n";

$perm = Permission::where('name', 'Create:Lead')->first();
echo "Permission Create:Lead guard: " . ($perm ? $perm->guard_name : 'not found') . "\n";
