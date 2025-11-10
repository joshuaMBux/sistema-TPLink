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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('action', ['create', 'update', 'delete', 'restore', 'login', 'logout', 'access'])->index();
            $table->string('auditable_type'); // Modelo afectado
            $table->unsignedBigInteger('auditable_id'); // ID del registro afectado
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('user_email')->nullable(); // Backup del email por si se borra el usuario
            $table->string('ip_address', 45);
            $table->string('user_agent', 500)->nullable();
            $table->json('old_values')->nullable(); // Valores anteriores
            $table->json('new_values')->nullable(); // Valores nuevos
            $table->string('url', 500)->nullable();
            $table->text('description')->nullable(); // Descripción del cambio
            $table->json('extra_data')->nullable(); // Datos adicionales
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->timestamp('created_at')->useCurrent();
            
            // Índices para optimizar consultas
            $table->index(['auditable_type', 'auditable_id']);
            $table->index(['user_id', 'created_at']);
            $table->index(['action', 'created_at']);
            $table->index(['risk_level', 'created_at']);
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
