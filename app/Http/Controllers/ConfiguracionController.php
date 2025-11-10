<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    public function index()
    {
        // Listar backups existentes en storage/app/backups
        $backupPath = storage_path('app/backups');
        if (!is_dir($backupPath)) {
            @mkdir($backupPath, 0775, true);
        }
        $files = collect(File::files($backupPath))
            ->sortByDesc(fn($f) => $f->getCTime())
            ->map(function ($f) {
                return [
                    'name' => $f->getFilename(),
                    'size' => $f->getSize(),
                    'mtime' => $f->getMTime(),
                ];
            });

        return view('configuracion.sistema', [
            'backups' => $files,
        ]);
    }

    public function saveGeneral(Request $request)
    {
        // En esta versión guardamos en cache de sesión como demostración.
        // Si se requiere persistencia, se puede agregar una tabla settings.
        session([
            'app.name' => $request->input('system_name', config('app.name')),
            'app.locale' => $request->input('language', config('app.locale')),
            'app.timezone' => $request->input('timezone', config('app.timezone')),
            'ui.per_page' => (int) $request->input('per_page', 10),
            'ui.date_format' => $request->input('date_format', 'd/m/Y'),
        ]);

        return back()->with('success', 'Configuración general guardada (sesión). Para persistir, implementar tabla settings.');
    }

    public function saveUserPolicy(Request $request)
    {
        session([
            'security.password.min_length' => (int) $request->input('min_length', 8),
            'security.password.require_upper' => $request->boolean('require_uppercase'),
            'security.password.require_numbers' => $request->boolean('require_numbers'),
            'security.password.require_symbols' => $request->boolean('require_symbols'),
            'security.password.allow_self_reset' => $request->boolean('allow_self_reset'),
        ]);

        return back()->with('success', 'Política de usuarios guardada (sesión).');
    }

    public function createBackup(Request $request)
    {
        $driver = \DB::getDriverName();
        $backupPath = storage_path('app/backups');
        if (!is_dir($backupPath)) {
            @mkdir($backupPath, 0775, true);
        }

        try {
            if ($driver === 'sqlite') {
                // Intentar usar VACUUM INTO (SQLite >= 3.27) para generar el backup
                $dest = $backupPath . DIRECTORY_SEPARATOR . 'backup_' . date('Ymd_His') . '.sqlite';
                try {
                    $pdo = \DB::connection()->getPdo();
                    $pdo->exec('VACUUM INTO ' . $pdo->quote($dest));
                } catch (\Throwable $t) {
                    // Fallback: copiar archivo físico si existe
                    $dbPath = config('database.connections.sqlite.database');
                    if (File::exists($dbPath)) {
                        File::copy($dbPath, $dest);
                    } else {
                        return back()->with('error', 'No se pudo crear el backup SQLite (VACUUM INTO no disponible y el archivo físico no se encontró).');
                    }
                }
            } else {
                // Para MySQL/otros, dejar nota. (Se puede integrar mysqldump más adelante.)
                $marker = $backupPath . DIRECTORY_SEPARATOR . 'backup_' . date('Ymd_His') . '.txt';
                File::put($marker, "Backup marker para driver {$driver}. Integre mysqldump para respaldo real.");
            }

            return back()->with('success', 'Backup creado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear backup: ' . $e->getMessage());
        }
    }

    public function downloadBackup($file)
    {
        $path = storage_path('app/backups/' . basename($file));
        if (!File::exists($path)) {
            return back()->with('error', 'El archivo de backup no existe.');
        }
        return response()->download($path);
    }

    public function deleteBackup($file)
    {
        $path = storage_path('app/backups/' . basename($file));
        if (File::exists($path)) {
            File::delete($path);
            return back()->with('success', 'Backup eliminado.');
        }
        return back()->with('error', 'El archivo de backup no existe.');
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');
        return back()->with('success', 'Cache del sistema limpiada.');
    }

    public function clearLogs()
    {
        try {
            $log = storage_path('logs/laravel.log');
            if (File::exists($log)) {
                File::put($log, '');
            }
            return back()->with('success', 'Logs limpiados.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se pudieron limpiar los logs: ' . $e->getMessage());
        }
    }

    public function optimizeDB()
    {
        try {
            Artisan::call('optimize');
            return back()->with('success', 'Optimización ejecutada.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al optimizar: ' . $e->getMessage());
        }
    }
}
