<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('candidate')->after('password');
            $table->boolean('is_locked')->default(false)->after('role');
            $table->string('phone', 20)->nullable()->after('is_locked');
            $table->date('birthday')->nullable()->after('phone');
            $table->string('address')->nullable()->after('birthday');
            $table->string('avatar')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_locked', 'phone', 'birthday', 'address', 'avatar']);
        });
    }
};
