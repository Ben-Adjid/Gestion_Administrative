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
        Schema::create('actes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dossier_id')->constrained()->onDelete('cascade');
            $table->string('acte_number')->unique();
            $table->date('acte_date');
            $table->string('lieu');
            $table->json('content');
            $table->string('qr_code_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->enum('status', ['brouillon', 'valide', 'signe', 'archive'])->default('brouillon');
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actes');
    }
};
