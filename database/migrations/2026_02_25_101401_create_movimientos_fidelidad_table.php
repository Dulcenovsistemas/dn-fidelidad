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
        Schema::create('movimientos_fidelidad', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cliente_id')
                  ->constrained('clientes')
                  ->cascadeOnDelete();
                  
            $table->enum('tipo',['compra','recompensa_canjeada','ajuste']);

            $table->unsignedBigInteger('cantidad')->default(1);
            $table->string('descripcion')->nullable();
            
            $table->timestamps();

            //indice para consultas rapidas
            $table->index(['cliente_id','created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_fidelidad');
    }
};
