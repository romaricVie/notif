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
        Schema::create('echeanciers', function (Blueprint $table) {
            $table->id();
            $table->string('designation');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->dateTime('date_notif');
            $table->string('montant')->nullable();
           // $table->enum('etat',['en_cours','regler','partiel']);
            $table->string('doc')->nullable();
            $table->string('observation')->nullable();
            $table->foreignId('beneficiaire_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->foreignId('service_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
           $table->foreignId('user_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('echeanciers');
    }
};
