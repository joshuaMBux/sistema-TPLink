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
        // Tabla de configuraciones de backup
        if (!Schema::hasTable('backup_configurations')) {
            Schema::create('backup_configurations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->enum('type', ['full', 'incremental', 'differential'])->default('full');
                $table->enum('frequency', ['manual', 'daily', 'weekly', 'monthly'])->default('daily');
                $table->time('scheduled_time')->nullable(); // Hora del backup automático
                $table->json('schedule_config')->nullable(); // Configuración avanzada de horarios
                $table->json('include_tables')->nullable(); // Tablas específicas a incluir
                $table->json('exclude_tables')->nullable(); // Tablas a excluir
                $table->boolean('include_files')->default(false); // Incluir archivos del storage
                $table->string('storage_driver')->default('local'); // local, s3, ftp, etc.
                $table->json('storage_config')->nullable(); // Configuración del almacenamiento
                $table->boolean('compress')->default(true);
                $table->integer('retention_days')->default(30); // Días a mantener backups
                $table->integer('max_backups')->default(10); // Máximo número de backups
                $table->boolean('active')->default(true);
                $table->boolean('send_notifications')->default(true);
                $table->json('notification_emails')->nullable();
                $table->timestamps();
            });
        }

        // Tabla de historial de backups
        if (!Schema::hasTable('backup_history')) {
            Schema::create('backup_history', function (Blueprint $table) {
                $table->id();
                $table->foreignId('backup_configuration_id')->nullable()->constrained('backup_configurations')->onDelete('set null');
                $table->string('filename');
                $table->string('file_path');
                $table->enum('type', ['full', 'incremental', 'differential', 'manual']);
                $table->enum('status', ['running', 'completed', 'failed', 'cancelled'])->default('running');
                $table->bigInteger('file_size')->nullable(); // Tamaño en bytes
                $table->string('file_hash', 64)->nullable(); // Hash para verificar integridad
                $table->timestamp('started_at');
                $table->timestamp('completed_at')->nullable();
                $table->integer('duration_seconds')->nullable(); // Duración en segundos
                $table->text('error_message')->nullable();
                $table->json('statistics')->nullable(); // Estadísticas del backup
                $table->foreignId('initiated_by')->nullable()->constrained('users')->onDelete('set null');
                $table->boolean('is_verified')->default(false); // Si se verificó la integridad
                $table->timestamp('verified_at')->nullable();
                $table->timestamp('expires_at')->nullable(); // Cuando expira automáticamente
                $table->boolean('is_restored')->default(false); // Si se usó para restaurar
                $table->timestamp('last_accessed')->nullable();
                $table->timestamps();
                
                $table->index(['status', 'created_at']);
                $table->index(['backup_configuration_id', 'created_at']);
                $table->index('expires_at');
            });
        }

        // Tabla de restauraciones
        if (!Schema::hasTable('backup_restorations')) {
            Schema::create('backup_restorations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('backup_history_id')->constrained('backup_history')->onDelete('cascade');
                $table->enum('status', ['running', 'completed', 'failed', 'cancelled'])->default('running');
                $table->enum('type', ['full', 'partial', 'tables_only', 'files_only']);
                $table->json('restore_options')->nullable(); // Opciones específicas de restauración
                $table->timestamp('started_at');
                $table->timestamp('completed_at')->nullable();
                $table->integer('duration_seconds')->nullable();
                $table->text('error_message')->nullable();
                $table->json('statistics')->nullable();
                $table->foreignId('initiated_by')->constrained('users');
                $table->text('reason')->nullable(); // Razón de la restauración
                $table->json('pre_restoration_snapshot')->nullable(); // Snapshot antes de restaurar
                $table->timestamps();
                
                $table->index(['status', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backup_restorations');
        Schema::dropIfExists('backup_history');
        Schema::dropIfExists('backup_configurations');
    }
};
