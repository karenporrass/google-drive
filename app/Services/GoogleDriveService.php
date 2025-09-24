<?php

namespace App\Services;

use Exception;
use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;

class GoogleDriveService
{
    protected $drive;

    public function __construct()
    {
        $client = new Google_Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));

        $accessToken = $client->fetchAccessTokenWithRefreshToken(config('services.google.refresh_token'));

        if (isset($accessToken['error'])) {
            throw new Exception("Error al obtener access token: " . json_encode($accessToken));
        }

        $client->setAccessToken($accessToken);
        $this->drive = new Google_Service_Drive($client);
    }

    public function upload(string $path, string $fileName, string $mimeType): ?string
    {
        $fileMetadata = new Google_Service_Drive_DriveFile([
            'name' => $fileName,
        ]);

        if ($folderId = config('services.google.folder_id')) {
            $fileMetadata->setParents([$folderId]);
        }

        $createdFile = $this->drive->files->create($fileMetadata, [
            'data' => file_get_contents($path),
            'mimeType' => $mimeType,
            'uploadType' => 'multipart',
            'fields' => 'id'
        ]);

        return $createdFile->id ?? null;
    }
}
