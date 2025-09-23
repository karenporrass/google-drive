<?php

namespace App\Http\Controllers;

use App\Models\FileRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;

class FileController extends Controller
{
    public function upload(Request $request)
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

        if ($ext === 'csv' || $mime === 'text/csv' || $mime === 'text/plain') {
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

        if ($ext === 'pdf' || $mime === 'application/pdf') {
            $content = file_get_contents($file->getRealPath());
            preg_match_all('/\/Type\s*\/Page\b/', $content, $matches);
            $pages = count($matches[0]);
            if ($pages < 1 || $pages > 10) {
                return response()->json(['error' => "PDF debe tener entre 1 y 10 páginas (detectadas: $pages)"], 422);
            }
        }

        try {
            $client = new Google_Client();
            $client->setClientId(config('services.google.client_id', env('GOOGLE_DRIVE_CLIENT_ID')));
            $client->setClientSecret(config('services.google.client_secret', env('GOOGLE_DRIVE_CLIENT_SECRET')));
            $refreshToken = env('GOOGLE_DRIVE_REFRESH_TOKEN');
            if (!$refreshToken) {
                return response()->json(['error' => 'No se encontró GOOGLE_DRIVE_REFRESH_TOKEN en .env'], 500);
            }

            $accessToken = $client->fetchAccessTokenWithRefreshToken($refreshToken);
            if (isset($accessToken['error'])) {
                return response()->json(['error' => 'Error al obtener access token: ' . json_encode($accessToken)], 500);
            }
            $client->setAccessToken($accessToken);

            $driveService = new App\Http\Controllers\Google_Service_Drive($client);

            $fileMetadata = new App\Http\Controllers\Google_Service_Drive_DriveFile([
                'name' => $originalName,
                'parents' => env('GOOGLE_DRIVE_FOLDER') ? [env('GOOGLE_DRIVE_FOLDER')] : []
            ]);

            $createdFile = $driveService->files->create($fileMetadata, [
                'data' => file_get_contents($file->getRealPath()),
                'mimeType' => $mime,
                'uploadType' => 'multipart',
                'fields' => 'id'
            ]);

            $driveId = $createdFile->id ?? null;
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Error subiendo a Drive: ' . $e->getMessage()], 500);
        }

        $record = FileRecord::create([
            'original_name' => $originalName,
            'mime' => $mime,
            'size' => $size,
            'uploaded_at' => now(),
            'user_id' => $request->user()?->id,
            'drive_id' => $driveId,
        ]);

        return response()->json(['success' => true, 'record' => $record], 201);
    }

    public function index()
    {
        return response()->json(FileRecord::orderBy('uploaded_at', 'desc')->get());
    }
}
