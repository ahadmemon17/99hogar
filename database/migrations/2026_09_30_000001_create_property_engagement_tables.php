<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_favorites', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('property_id');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['user_id', 'property_id']);
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('property_view_events', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('property_id');
            $table->unsignedInteger('owner_id');
            $table->unsignedInteger('viewer_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['owner_id', 'created_at']);
            $table->index(['property_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_view_events');
        Schema::dropIfExists('property_favorites');
    }
};