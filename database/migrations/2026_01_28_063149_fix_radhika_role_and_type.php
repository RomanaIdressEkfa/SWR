<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $email = 'radhika.employee@swr.com';
        $user = User::where('email', $email)->first();

        if ($user) {
            // Update user_type and role column
            $user->user_type = 'employee';
            $user->role = 'employee';
            $user->save();

            // Sync roles
            $employeeRole = Role::where('slug', 'employee')->first();
            if ($employeeRole) {
                $user->roles()->sync([$employeeRole->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We can revert changes if needed, but data fixes are usually one-way or hard to revert exactly.
        // For now we leave it empty or try to revert to 'customer' if that was the state.
        $email = 'radhika.employee@swr.com';
        $user = User::where('email', $email)->first();

        if ($user) {
             // Revert logic if strictly necessary (omitted for simplicity as previous state was broken)
        }
    }
};
