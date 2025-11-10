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
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('level', ['debug', 'info', 'warning', 'error', 'critical'])->default('info');
            $table->string('message', 1000);
            $table->json('context')->nullable(); // Para datos adicionales
            $table->string('channel')->default('system'); // web, api, artisan, etc.
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('method', 10)->nullable(); // GET, POST, etc.
            $table->json('request_data')->nullable(); // Datos de la petición
            $table->string('session_id', 100)->nullable();
            $table->decimal('execution_time', 8, 3)->nullable(); // Tiempo de ejecución en ms
            $table->integer('memory_usage')->nullable(); // Uso de memoria en bytes
            $table->boolean('read')->default(false); // Para marcar como leído
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            
            // Índices para optimizar consultas
            $table->index(['level', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index(['channel', 'created_at']);
            $table->index('read');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};
