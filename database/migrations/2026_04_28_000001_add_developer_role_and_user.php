<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // This migration creates a role only, never a privileged login.
        $timestamp = now();
        DB::table('roles')->updateOrInsert(
            ['id' => 6],
            [
                'name' => 'Developer',
                'slug' => 'developer',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]
        );
    }

    public function down(): void
    {
        // Existing locally provisioned users must not be deleted by rollback.
        if (! DB::table('users')->where('role_id', 6)->exists()) {
            DB::table('roles')->where('id', 6)->where('slug', 'developer')->delete();
        }
    }
};
