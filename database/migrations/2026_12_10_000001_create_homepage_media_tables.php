<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clinical_cases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('published')->default(false);
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->timestamps();
        });

        Schema::create('medical_service_images', function (Blueprint $table) {
            $table->string('service_key')->primary();
            $table->json('photo')->nullable();
        });

        DB::table('medical_service_images')->insert([
            ['service_key' => 'dental'],
            ['service_key' => 'hair'],
            ['service_key' => 'plastic'],
            ['service_key' => 'spine'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_service_images');
        Schema::dropIfExists('clinical_cases');
    }
};
