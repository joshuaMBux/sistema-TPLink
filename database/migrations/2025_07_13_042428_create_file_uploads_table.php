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
        Schema::create('file_uploads', function (Blueprint $table) {
            $table->id();
            $table->string('filename'); // Nombre original del archivo
            $table->string('stored_name'); // Nombre con el que se guardó
            $table->string('path'); // Ruta completa del archivo
            $table->string('mime_type', 100); // Tipo MIME
            $table->bigInteger('file_size'); // Tamaño en bytes
            $table->string('hash', 64)->unique(); // Hash SHA256 para evitar duplicados
            $table->string('category', [
                'comprobante_pago', 
                'documento_cliente', 
                'contrato', 
                'factura', 
                'reporte', 
                'respaldo',
                'ticket_soporte',
                'otro'
            ])->default('otro');
            $table->string('uploadable_type'); // Tipo del modelo relacionado
            $table->unsignedBigInteger('uploadable_id'); // ID del modelo relacionado
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Metadatos adicionales (dimensiones, etc.)
            $table->boolean('is_public')->default(false); // Si es accesible públicamente
            $table->boolean('is_verified')->default(false); // Si ha sido verificado
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('expires_at')->nullable(); // Para archivos temporales
            $table->timestamps();
            
            // Índices
            $table->index(['uploadable_type', 'uploadable_id']);
            $table->index(['category', 'created_at']);
            $table->index(['uploaded_by', 'created_at']);
            $table->index('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_uploads');
    }
};
