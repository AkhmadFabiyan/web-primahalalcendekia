<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$roles = Spatie\Permission\Models\Role::where('name', 'Marketing')->get();
foreach ($roles as $r) {
    echo "Role ID: {$r->id}, Name: {$r->name}, Guard: {$r->guard_name}\n";
    echo "Perms count: " . $r->permissions()->count() . "\n";
}

$user = App\Models\User::find('019fd459-8a0e-7194-99a1-7e05bcb3e675');
echo "User roles:\n";
foreach ($user->roles as $r) {
    echo "- Role ID: {$r->id}, Name: {$r->name}, Guard: {$r->guard_name}\n";
}
