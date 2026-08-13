<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::find('019fd459-8a0e-7194-99a1-7e05bcb3e675');
echo "User permissions via role: \n";
$role = $user->roles()->first();
foreach ($role->permissions as $p) {
    if ($p->name === 'Create:Lead') {
         echo "Found Create:Lead in role!\n";
    }
}
echo "User can Create:Lead? " . ($user->can('Create:Lead') ? 'Yes' : 'No') . "\n";
