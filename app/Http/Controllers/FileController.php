<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $uploads = Upload::with('user')->orderBy('created_at', 'desc')->get();
            $users = User::orderBy('created_at', 'desc')->get();
        } else {
            $uploads = Upload::with('user')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
            $users = collect();
        }

        return view('dashboard', compact('uploads', 'users'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt,zip,rar|max:5120', // 5MB max
            'description' => 'nullable|string|max:255'
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat: jpg, jpeg, png, gif, pdf, doc, docx, txt, zip, rar',
            'file.max' => 'File maksimal 5MB'
        ]);

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $filename = pathinfo($originalName, PATHINFO_FILENAME);

            $newFilename = $filename . '_' . time() . '.' . $extension;

            $path = $file->storeAs('uploads', $newFilename, 'public');

            Upload::create([
                'filename' => $originalName,
                'stored_filename' => $newFilename,
                'filepath' => $path,
                'file_size' => $file->getSize(),
                'file_type' => $extension,
                'description' => $request->description,
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('dashboard')->with('success', 'File berhasil diupload!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupload file: ' . $e->getMessage());
        }
    }


    public function download(Upload $upload)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $upload->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mendownload file ini.');
        }

        $filePath = storage_path('app/public/' . $upload->filepath);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        return response()->download($filePath, $upload->filename);
    }


    public function destroy(Upload $upload)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $upload->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus file ini.');
        }

        try {
            if (Storage::disk('public')->exists($upload->filepath)) {
                Storage::disk('public')->delete($upload->filepath);
            }

            $upload->delete();

            return redirect()->route('dashboard')->with('success', 'File berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }


    public function show(Upload $upload)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $upload->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat file ini.');
        }

        return view('files.show', compact('upload'));
    }
}
