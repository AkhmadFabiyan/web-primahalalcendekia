<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Enums\ClientType;
use App\Models\Client;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

DB::statement('SET FOREIGN_KEY_CHECKS=0;');
User::truncate();
Client::truncate();
Partner::truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

echo "Testing Partner Creation...\n";
$partner = Partner::create([
    'partner_code' => 'PARTNER-2026-0001',
    'name' => 'PT Mitra Sejati',
    'pic_name' => 'Budi',
    'phone' => '08123456789',
    'email' => 'budi@mitra.com',
]);
echo "Partner ID (UUID): {$partner->id}\n";

echo "\nTesting DIRECT Client Creation...\n";
$clientDirect = Client::create([
    'business_id' => 'PHC-HAL-2026-0001',
    'client_type' => ClientType::DIRECT,
    'company_name' => 'PT Langsung Sukses',
    'company_type' => 'PT',
    'business_sector' => 'F&B',
    'address' => 'Jl. Merdeka 1',
    'city' => 'Jakarta',
    'province' => 'DKI Jakarta',
    'postal_code' => '12345',
    'pic_name' => 'Andi',
    'pic_phone' => '08987654321',
    'pic_email' => 'andi@langsung.com',
]);
echo "Direct Client ID (UUID): {$clientDirect->id}\n";

echo "\nTesting PARTNER Client Creation...\n";
$clientPartner = Client::create([
    'business_id' => 'PHC-HAL-2026-0002',
    'client_type' => ClientType::PARTNER,
    'partner_id' => $partner->id,
    'company_name' => 'PT Lewat Mitra',
    'company_type' => 'PT',
    'business_sector' => 'Kosmetik',
    'address' => 'Jl. Sudirman 2',
    'city' => 'Bandung',
    'province' => 'Jawa Barat',
    'postal_code' => '54321',
    'pic_name' => 'Caca',
    'pic_phone' => '08765432109',
    'pic_email' => 'caca@lewatmitra.com',
]);
echo "Partner Client ID (UUID): {$clientPartner->id}\n";

echo "\nTesting Unique Constraints...\n";
try {
    Client::create([
        'business_id' => 'PHC-HAL-2026-0001', // duplicate
        'client_type' => ClientType::DIRECT,
        'company_name' => 'Duplicate',
        'company_type' => 'PT',
        'business_sector' => 'F&B',
        'address' => 'Jl',
        'city' => 'JKT',
        'province' => 'DKI',
        'postal_code' => '123',
        'pic_name' => 'Test',
        'pic_phone' => '123',
        'pic_email' => 'test@test.com',
    ]);
    echo "ERROR: Should have failed duplicate business_id\n";
} catch (Exception $e) {
    echo "SUCCESS: Duplicate business_id prevented.\n";
}

echo "\nTesting User relation with Client (Unique Constraint)...\n";
$user1 = User::create([
    'name' => 'Klien 1',
    'email' => 'klien1@primahalalcendekia.com',
    'password' => bcrypt('password'),
    'phone' => '0811111',
    'status' => 'ACTIVE',
    'client_id' => $clientDirect->id,
]);
echo "User 1 created linked to Direct Client.\n";

try {
    User::create([
        'name' => 'Klien 2',
        'email' => 'klien2@primahalalcendekia.com',
        'password' => bcrypt('password'),
        'phone' => '0822222',
        'status' => 'ACTIVE',
        'client_id' => $clientDirect->id, // Duplicate client_id
    ]);
    echo "ERROR: Should have failed duplicate user.client_id\n";
} catch (Exception $e) {
    echo "SUCCESS: Duplicate user.client_id prevented.\n";
}

echo "\nTesting Soft Delete...\n";
$clientPartner->delete();
if ($clientPartner->trashed()) {
    echo "SUCCESS: Client is soft deleted.\n";
} else {
    echo "ERROR: Client is not soft deleted.\n";
}

echo "\nTesting Partner ID validation...\n";
try {
    Client::create([
        'business_id' => 'PHC-HAL-2026-0003',
        'client_type' => ClientType::PARTNER,
        // partner_id missing
        'company_name' => 'PT Missing Partner',
        'company_type' => 'PT',
        'business_sector' => 'F&B',
        'address' => 'Jl',
        'city' => 'JKT',
        'province' => 'DKI',
        'postal_code' => '123',
        'pic_name' => 'Test',
        'pic_phone' => '123',
        'pic_email' => 'test@test.com',
    ]);
    echo "ERROR: Should have failed missing partner_id\n";
} catch (Exception $e) {
    echo 'SUCCESS: Missing partner_id for PARTNER prevented. ('.$e->getMessage().")\n";
}

try {
    $directClientWithPartner = Client::create([
        'business_id' => 'PHC-HAL-2026-0004',
        'client_type' => ClientType::DIRECT,
        'partner_id' => $partner->id, // this should be cleared
        'company_name' => 'PT Direct With Partner',
        'company_type' => 'PT',
        'business_sector' => 'F&B',
        'address' => 'Jl',
        'city' => 'JKT',
        'province' => 'DKI',
        'postal_code' => '123',
        'pic_name' => 'Test',
        'pic_phone' => '123',
        'pic_email' => 'test@test.com',
    ]);
    if ($directClientWithPartner->partner_id === null) {
        echo "SUCCESS: partner_id cleared for DIRECT client.\n";
    } else {
        echo "ERROR: partner_id was not cleared for DIRECT client.\n";
    }
} catch (Exception $e) {
    echo "ERROR: Creation failed for DIRECT with partner_id.\n";
}

echo "\nDone!\n";
