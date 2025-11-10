<?php

namespace App\Http\Controllers;

use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FileUploadController extends Controller
{
    /**
     * Display a listing of file uploads.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = FileUpload::with(['user', 'uploadable']);

        // Filtros
        if ($request->filled('type')) {
            $query->where('file_type', $request->type);
        }

        if ($request->filled('uploadable_type')) {
            $query->where('uploadable_type', $request->uploadable_type);
        }

        if ($request->filled('verified')) {
            $query->where('is_verified', $request->boolean('verified'));
        }

        if ($request->filled('user_id')) {
            $query->where('uploaded_by', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $files = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $files,
                'statistics' => FileUpload::getStatistics()
            ]);
        }

        return view('file_uploads.index', compact('files'));
    }

    /**
     * Show the form for creating a new file upload.
     */
    public function create(): View
    {
        return view('file_uploads.create');
    }

    /**
     * Store a newly uploaded file.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'uploadable_type' => 'nullable|string',
            'uploadable_id' => 'nullable|integer',
            'description' => 'nullable|string|max:500',
            'is_public' => 'boolean',
            'category' => 'nullable|string|max:100'
        ]);

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->store('uploads', 'public');

            $fileUpload = FileUpload::create([
                'original_name' => $file->getClientOriginalName(),
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
                'file_extension' => $file->getClientOriginalExtension(),
                'hash_md5' => md5_file($file->getRealPath()),
                'hash_sha256' => hash_file('sha256', $file->getRealPath()),
                'uploadable_type' => $request->uploadable_type,
                'uploadable_id' => $request->uploadable_id,
                'uploaded_by' => Auth::id(),
                'description' => $request->description,
                'is_public' => $request->boolean('is_public', false),
                'category' => $request->category,
                'metadata' => [
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'upload_method' => 'web'
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Archivo subido exitosamente',
                'data' => $fileUpload->load('user')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified file upload.
     */
    public function show(FileUpload $fileUpload): View|JsonResponse
    {
        $fileUpload->load(['user', 'uploadable']);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $fileUpload
            ]);
        }

        return view('file_uploads.show', compact('fileUpload'));
    }

    /**
     * Download a file.
     */
    public function download(FileUpload $fileUpload)
    {
        if (!$fileUpload->exists()) {
            abort(404, 'Archivo no encontrado');
        }

        // Incrementar contador de descargas
        $fileUpload->increment('download_count');

        return Storage::disk('public')->download($fileUpload->file_path, $fileUpload->original_name);
    }

    /**
     * Update the specified file upload.
     */
    public function update(Request $request, FileUpload $fileUpload): JsonResponse
    {
        $request->validate([
            'description' => 'nullable|string|max:500',
            'is_public' => 'boolean',
            'category' => 'nullable|string|max:100'
        ]);

        $fileUpload->update($request->only([
            'description', 'is_public', 'category'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Archivo actualizado exitosamente',
            'data' => $fileUpload->fresh()->load('user')
        ]);
    }

    /**
     * Remove the specified file upload.
     */
    public function destroy(FileUpload $fileUpload): JsonResponse
    {
        try {
            // Eliminar archivo físico
            if (Storage::disk('public')->exists($fileUpload->file_path)) {
                Storage::disk('public')->delete($fileUpload->file_path);
            }

            $fileUpload->delete();

            return response()->json([
                'success' => true,
                'message' => 'Archivo eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify file integrity.
     */
    public function verify(FileUpload $fileUpload): JsonResponse
    {
        $result = $fileUpload->verifyIntegrity();

        return response()->json([
            'success' => true,
            'verified' => $result,
            'message' => $result ? 'Archivo verificado correctamente' : 'Falla en la verificación del archivo'
        ]);
    }

    /**
     * Get files by uploadable entity.
     */
    public function byEntity(Request $request): JsonResponse
    {
        $request->validate([
            'uploadable_type' => 'required|string',
            'uploadable_id' => 'required|integer'
        ]);

        $files = FileUpload::where('uploadable_type', $request->uploadable_type)
                          ->where('uploadable_id', $request->uploadable_id)
                          ->with('user')
                          ->orderBy('created_at', 'desc')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $files
        ]);
    }

    /**
     * Bulk delete files.
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:file_uploads,id'
        ]);

        $files = FileUpload::whereIn('id', $request->ids)->get();
        $deleted = 0;

        foreach ($files as $file) {
            try {
                if (Storage::disk('public')->exists($file->file_path)) {
                    Storage::disk('public')->delete($file->file_path);
                }
                $file->delete();
                $deleted++;
            } catch (\Exception $e) {
                // Log error but continue
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Se eliminaron {$deleted} archivos",
            'deleted_count' => $deleted
        ]);
    }

    /**
     * Get file statistics.
     */
    public function statistics(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => FileUpload::getStatistics()
        ]);
    }
}
