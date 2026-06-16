<?php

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->nullable()->unique();
            $table->string('mobile')->unique();
            $table->string('email')->nullable();
            $table->string('fullName')->nullable();
            $table->string('nationalId')->nullable();
            $table->string('status')->default(\App\enum\UserStatusEnum::REGISTERED->value);
            $table->string('panel_type')->default(\App\enum\UserPanelTypeEnum::SIMPLE->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
