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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('dossier_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('reference_number')->unique();
            $table->enum('type', ['creation', 'modification', 'consultation', 'suppression', 'certificat']);
            $table->enum('status', ['soumis', 'en_examen', 'approuve', 'rejete', 'traite'])->default('soumis');
            $table->text('motif');
            $table->json('informations')->nullable();
            $table->text('commentaire_admin')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->timestamp('date_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
