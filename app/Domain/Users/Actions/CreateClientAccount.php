<?php

namespace App\Domain\Users\Actions;

use App\Enums\UserStatus;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CreateClientAccount
{
    public function execute(Client $client): User
    {
        // Idempotency check: return if user for this client already exists
        $existingUser = User::where('client_id', $client->id)->first();
        if ($existingUser) {
            return $existingUser;
        }

        $baseSlug = Str::slug($client->business_id);
        if (empty($baseSlug)) {
            $baseSlug = 'klien';
        }

        $email = $baseSlug.'@primahalalcendekia.com';
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = $baseSlug.$counter.'@primahalalcendekia.com';
            $counter++;
        }

        // Generate secure random password initially
        $randomPassword = Str::random(16);

        $user = User::create([
            'name' => $client->company_name,
            'email' => $email,
            'phone' => $client->pic_phone ?? '000000000000', // Assuming phone is needed, default if null
            'password' => Hash::make($randomPassword),
            'client_id' => $client->id,
            'status' => UserStatus::ACTIVE,
        ]);

        $user->assignRole('Klien');

        // Send activation/reset password link instead of plain text password
        $token = Password::getRepository()->create($user);
        $user->sendPasswordResetNotification($token);

        // Audit Log (Implementation details for logging should hook here or via Observers/Events)
        Log::info("Created client account for client {$client->id}", ['user_id' => $user->id, 'email' => $user->email]);

        return $user;
    }
}
