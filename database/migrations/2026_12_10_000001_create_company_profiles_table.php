<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('brand_name');
            $table->text('about_short');
            $table->text('about_detail');
            $table->text('vision');
            $table->text('mission');
            $table->text('address');
            $table->string('phone');
            $table->string('email');
            $table->string('operational_hours');
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};