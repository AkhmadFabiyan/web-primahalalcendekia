<?php
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Str;

app()[PermissionRegistrar::class]->forgetCachedPermissions();

$roles = [
    "Super Admin",
    "Direktur",
    "Manager Operasional",
    "Marketing",
    "Finance",
    "Entry",
    "SPV Entry",
    "Pendamping Auditor",
    "Auditor",
    "Admin Perusahaan",
    "Klien"
];

foreach ($roles as $idx => $roleName) {
    $role = Role::where("name", $roleName)->first();
    if (!$role) {
        $role = Role::create([
            "id" => Str::uuid()->toString(),
            "name" => $roleName,
            "guard_name" => "web"
        ]);
    }
    
    $emailPrefix = str_replace(" ", "", strtolower($roleName));
    $email = $emailPrefix . "@demo.com";
    
    $user = User::firstOrCreate(
        ["email" => $email],
        [
            "name" => $roleName . " Demo",
            "password" => Hash::make("password"),
            "phone" => "080000000" . str_pad((string)($idx+1), 2, "0", STR_PAD_LEFT),
        ]
    );
    
    if (!$user->hasRole($roleName)) {
        $user->assignRole($roleName);
    }
}
echo "Users and roles created successfully.\n";

