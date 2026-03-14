<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class DatabaseController extends Controller
{
    public function index()
    {
        return view('admin.database');
    }

    public function backup()
    {
        $dbHost = env('DB_HOST');
        $dbPort = env('DB_PORT');
        $dbUser = env('DB_USERNAME');
        $dbPass = env('DB_PASSWORD');
        $dbName = env('DB_DATABASE');

        $fileName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $storagePath = storage_path('app/backups');
        
        if (!File::exists($storagePath)) {
            File::makeDirectory($storagePath, 0755, true);
        }
        
        $filePath = $storagePath . '/' . $fileName;

        // Try to execute mysqldump
        $passwordCmd = $dbPass ? "-p" . escapeshellarg($dbPass) : "";
        $command = "mysqldump --user=" . escapeshellarg($dbUser) . " {$passwordCmd} --host=" . escapeshellarg($dbHost) . " --port=" . escapeshellarg($dbPort) . " " . escapeshellarg($dbName) . " > " . escapeshellarg($filePath);
        
        $output = [];
        $returnVar = null;
        exec($command, $output, $returnVar);

        // Fallback for XAMPP Windows if mysqldump is not in PATH
        if ($returnVar !== 0 && File::exists('C:\xampp\mysql\bin\mysqldump.exe')) {
            $command = "C:\\xampp\\mysql\\bin\\mysqldump.exe --user=" . escapeshellarg($dbUser) . " {$passwordCmd} --host=" . escapeshellarg($dbHost) . " --port=" . escapeshellarg($dbPort) . " " . escapeshellarg($dbName) . " > " . escapeshellarg($filePath);
            exec($command, $output, $returnVar);
        }

        if ($returnVar !== 0) {
            return back()->with('error', 'Gagal membuat backup. Pastikan mysqldump tersedia di server (atau XAMPP) dan dapat diakses.');
        }

        return Response::download($filePath)->deleteFileAfterSend(true);
    }

    public function reset()
    {
        try {
            Artisan::call('migrate:fresh', [
                '--force' => true,
                '--seed' => true,
            ]);

            return redirect('/login')->with('success', 'Database berhasil di-reset dan data awal TaskFlow sudah diisi ulang.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mereset database: ' . $e->getMessage());
        }
    }
}
