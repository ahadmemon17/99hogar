<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reels', function (Blueprint $table) {
            $table->string('approval_status', 20)->default('approved')->after('is_active');
            $table->index(['user_id', 'approval_status']);
        });

        DB::table('reels')
            ->whereNotNull('user_id')
            ->where('is_active', false)
            ->update(['approval_status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('reels', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'approval_status']);
            $table->dropColumn('approval_status');
        });
    }
};