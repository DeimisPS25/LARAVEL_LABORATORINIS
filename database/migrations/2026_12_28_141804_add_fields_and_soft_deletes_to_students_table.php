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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('surname');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->foreignId('grupe_id')->nullable()->constrained('grupes')->onDelete('set null');
            $table->date('gim_data')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Prideda deleted_at lauką
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
