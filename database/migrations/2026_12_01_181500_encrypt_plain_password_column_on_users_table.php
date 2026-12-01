<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('users', 'plain_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('plain_password')->nullable()->change();
            });

            // Encrypt any existing plaintext passwords idempotently
            DB::table('users')
                ->whereNotNull('plain_password')
                ->where('plain_password', '!=', '')
                ->orderBy('id')
                ->chunkById(100, function ($users) {
                    foreach ($users as $user) {
                        $raw = (string) $user->plain_password;
                        try {
                            Crypt::decryptString($raw);
                            // Already encrypted
                        } catch (DecryptException) {
                            DB::table('users')
                                ->where('id', $user->id)
                                ->update(['plain_password' => Crypt::encryptString($raw)]);
                        }
                    }
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally do not decrypt passwords back to plaintext on rollback
    }
};
