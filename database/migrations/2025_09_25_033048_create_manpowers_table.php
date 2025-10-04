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
        Schema::create('manpowers', function (Blueprint $table) {
        $table->id();
        $table->string('company_name');
        $table->string('industry');
        $table->string('company_location');
        $table->string('contact_name');
        $table->string('designation')->nullable();
        $table->string('contact_email')->unique();   // ✅ unique email
        $table->string('contact_phone')->unique();   // ✅ unique phone
        $table->text('manpower_type')->nullable();
        $table->string('number_workers')->nullable();
        $table->text('additional_notes')->nullable();
        $table->boolean('consent')->default(0);       // ✅ save consent
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manpowers');
    }
};
