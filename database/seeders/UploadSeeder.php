<?php

namespace Database\Seeders;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class UploadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!Storage::disk('public')->exists('uploads')) {
            Storage::disk('public')->makeDirectory('uploads');
        }

        $admin = User::where('email', 'admin@example.com')->first();
        $testUser = User::where('email', 'test@example.com')->first();
        $exampleUser = User::where('email', 'example@gmail.com')->first();

        if ($admin && !Upload::where('filename', 'modul8-1.png')->exists()) {
            $content = 'Ini adalah contoh file untuk testing aplikasi upload.';
            $filename = 'modul8-1.png';
            $storedFilename = 'modul8-1_' . time() . '.png';
            $filepath = 'uploads/' . $storedFilename;

            Storage::disk('public')->put($filepath, $content);

            Upload::create([
                'filename' => $filename,
                'stored_filename' => $storedFilename,
                'filepath' => $filepath,
                'file_size' => strlen($content),
                'file_type' => 'png',
                'description' => 'Sample file for testing',
                'user_id' => $admin->id,
            ]);
        }
    }
}
