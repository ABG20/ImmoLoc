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
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('titre');
            $table->text('description');
            $table->decimal('prix', 10, 2);
            $table->string('ville');
            $table->string('quartier');
            $table->integer('nombreChambres');
            $table->integer('nombreSallesDeBain');
            $table->string('surface')->nullable();
            $table->enum('etat', ['disponible','loué'])->default('disponible');
            $table->boolean('meublee')->default(false);
            $table->boolean('climatisation')->default(false);
            $table->boolean('sanitaire')->default(false);
            $table->boolean('nouvelleConstruction')->default(false);
            $table->date('datePublication');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('surfaceTerrain')->nullable();
            $table->integer('nombreEtages')->nullable();
            $table->integer('nombrePieces')->nullable();
            $table->string('photoprincipale');
            $table->string('visiteVideo')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('typede_bien_id')->constrained('typede_biens')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
