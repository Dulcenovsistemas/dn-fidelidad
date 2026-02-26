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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            $table->string('telefono')->unique();
            $table->string('email')->nullable();

            // token para qr(No usar id)
            $table->string('qr_token')->unique();

            //clave para promos
            $table->unsignedBigInteger('compras_ciclo')->default(0);

            //metricas
            $table->unsignedBigInteger('compras_totales')->default(0);
            $table->unsignedBigInteger('recompensas_dispoibles')->default(0);

            //futuro Google Wallet
            $table->string('wallet_object_id')->nullable()->index();
            
            $table->timestamps();

            //indices utiles
            $table->index('telefono');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
