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
        Schema::create('masters', function (Blueprint $table) {
            $table->id();
            $table->string('conjunto',10);
            $table->string('id_usuario',50);
            $table->string('id_vendedor',4);
            $table->string('id_bodega',4);
            $table->string('nivel_precio',12);
            $table->string('descripcion',200);
            $table->string('tipo',30);
            $table->boolean('activo');
            $table->timestamps();
            //$table->string('documento_idt',12);
            //$table->string('telefono',12);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masters');
    }
};
