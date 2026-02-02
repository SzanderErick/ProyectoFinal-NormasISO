<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('documento_normativo_id')->constrained('documentos_normativos')->onDelete('cascade');
            $table->foreignId('compra_id')->constrained()->onDelete('cascade');
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_vencimiento')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'documento_normativo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accesos');
    }
};
