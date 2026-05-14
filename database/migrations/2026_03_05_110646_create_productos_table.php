<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('precio_venta', 10, 2);
            $table->text('descripcion')->nullable();
            $table->integer('stock');
            $table->integer('stock_minimo')->default(0);
            $table->string('imagen')->nullable();
            $table->string('estado');
            $table->string('registrado_por')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};