<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extension_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('extension_id')
                ->constrained('extensions')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->timestamps();

            $table->unique(['extension_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extension_user');
    }
};
