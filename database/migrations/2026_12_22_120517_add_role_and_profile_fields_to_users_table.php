<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 32)->default(UserRole::Customer->value)->after('password')->index();
            $table->string('phone', 50)->nullable()->after('role');
            $table->string('company', 120)->nullable()->after('phone');
            $table->string('job_title', 120)->nullable()->after('company');
            $table->boolean('is_active')->default(true)->after('job_title')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['role', 'phone', 'company', 'job_title', 'is_active']);
        });
    }
};
