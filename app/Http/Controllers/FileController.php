<?php

namespace App\Http\Controllers;

use App\Models\FileRecord;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Throwable;

class FileController extends Controller
{
    public function upload(Request $request, GoogleDriveService $driveService)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:5120|mimes:pdf,csv,txt'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $mime = $file->getMimeType();
        $size = $file->getSize();
        $originalName = $file->getClientOriginalName();

        if ($ext === 'csv') {
            $handle = fopen($file->getRealPath(), 'r');
            $header = fgetcsv($handle);
            fclose($handle);

            $expected = ['nombre', 'correo', 'edad'];
            $lower = array_map('strtolower', $header ?: []);
            foreach ($expected as $col) {
                if (!in_array($col, $lower)) {
                    return response()->json(['error' => "CSV inválido: falta columna $col"], 422);
                }
            }
        }

        if ($ext === 'pdf') {
            $content = file_get_contents($file->getRealPath());
            preg_match_all('/\/Type\s*\/Page\b/', $content, $matches);
            $pages = count($matches[0]);
            if ($pages < 1 || $pages > 10) {
                return response()->json(['error' => "PDF debe tener entre 1 y 10 páginas (detectadas: $pages)"], 422);
            }
        }

        try {
            $driveId = $driveService->upload(
                $file->getRealPath(),
                $originalName,
                $mime
            );
        } catch (Throwable $e) {
            Log::error('Error subiendo a Drive: ' . $e->getMessage());
            return response()->json(['error' => 'Error subiendo a Drive'], 500);
        }

        $record = FileRecord::create([
            'original_name' => $originalName,
            'mime'          => $mime,
            'size'          => $size,
            'uploaded_at'   => now(),
            'user_id'       => null,
            'drive_id'      => $driveId,
        ]);

        return response()->json(['success' => true, 'record' => $record], 201);
    }

    public function index()
    {
        return response()->json(FileRecord::orderBy('uploaded_at', 'desc')->get());
    }
}
