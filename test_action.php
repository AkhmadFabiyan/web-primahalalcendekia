<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Domain\Users\Actions\CreateClientAccount;
use App\Models\Client;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

if (! Schema::hasTable('clients')) {
    Schema::create('clients', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('name');
        $table->string('phone')->nullable();
        $table->timestamps();
    });
}

// Create dummy client
$client = Client::create([
    'name' => 'PT Test Client',
    'phone' => '08123456789',
]);

$action = new CreateClientAccount;

// Test 1: Creation
$user1 = $action->execute($client);
echo "User 1 created: {$user1->email} with Role: {$user1->roles->first()->name}\n";

// Test 2: Idempotency
$user2 = $action->execute($client);
echo "User 2 (idempotent) email: {$user2->email}\n";
echo 'Are they the same ID? '.($user1->id === $user2->id ? 'YES' : 'NO')."\n";
