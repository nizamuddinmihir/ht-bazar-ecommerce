<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'Backup the database and upload to Google Drive';

    public function handle()
    {
        $backupFilePath = $this->createDatabaseBackup();

        if ($backupFilePath) {
            $this->info("Database backup created: $backupFilePath");
            $this->uploadToGoogleDrive($backupFilePath);
        } else {
            $this->error('Failed to create the database backup.');
        }
    }

    private function createDatabaseBackup()
    {
        $dbHost = env('DB_HOST');
        $dbName = env('DB_DATABASE');
        $dbUser = env('DB_USERNAME');
        $dbPass = env('DB_PASSWORD');
        $backupDir = storage_path('app/backups');
        $backupFileName = date('Y-m-d_H-i-s') . '_backup.sql';
        $backupFilePath = "$backupDir/$backupFileName";

        // Ensure the backup directory exists
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // Create the backup using `mysqldump`
        // need to change this for live server
        // $mysqldump = "/Users/Shared/DBngin/mysql/8.0.33/bin/mysqldump";
        $mysqldump = "/usr/bin/mysqldump";
        $command = sprintf(
            "$mysqldump -h%s -u%s -p%s %s > %s",
            escapeshellarg($dbHost),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($backupFilePath)
        );

        exec($command);

        return file_exists($backupFilePath) ? $backupFilePath : false;
    }

    private function uploadToGoogleDrive($filePath)
    {
        $accessToken = $this->getGoogleAccessToken();

        $fileName = basename($filePath);
        $fileData = file_get_contents($filePath);
        $folderId = env('GOOGLE_DRIVE_FOLDER_ID');

        $url = 'https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart';

        // Add folder ID if available

        $metadata = [
            'name' => $fileName,
        ];
    
        // Add the folder ID to metadata if specified
        if ($folderId) {
            $metadata['parents'] = [$folderId];
        }

        Log::info($url);

        $boundary = uniqid();
        $body = "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"metadata\"\r\n";
        $body .= "Content-Type: application/json; charset=UTF-8\r\n\r\n";
        $body .= json_encode($metadata) . "\r\n";
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"file\"; filename=\"$fileName\"\r\n";
        $body .= "Content-Type: application/octet-stream\r\n\r\n";
        $body .= $fileData . "\r\n";
        $body .= "--$boundary--";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'multipart/related; boundary=' . $boundary,
        ])->withBody($body, 'multipart/related; boundary=' . $boundary)->post($url);

        if ($response->ok()) {
            $this->info('Database backup uploaded to Google Drive successfully.');
            // Delete the local file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        } else {
            $this->error('Failed to upload the backup to Google Drive.');
            $this->error('Response: ' . $response->body());
        }
    }

    private function getGoogleAccessToken()
    {
        $clientId = env('GOOGLE_CLIENT_ID');
        $clientSecret = env('GOOGLE_CLIENT_SECRET');
        $refreshToken = env('GOOGLE_DRIVE_REFRESH_TOKEN');

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->ok()) {
            // laravel log
            
            $accessToken = $response->json()['access_token'];

            Log::info("token $accessToken");
            return $accessToken;
        }

        throw new \Exception('Failed to refresh Google access token: ' . $response->body());
    }
}
