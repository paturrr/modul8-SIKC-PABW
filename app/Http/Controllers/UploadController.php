<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Upload;

class UploadController extends Controller
{
    public function index()
    {
        $uploads = Upload::with('user')->orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('uploads'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', 'File berhasil diupload!');
    }

    public function destroy(Upload $upload)
    {
        if ($upload->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return redirect()->route('dashboard')->with('success', 'File berhasil dihapus!');
    }
}
