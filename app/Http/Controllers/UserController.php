<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{

    public function destroy(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'You are not authorized to delete users.');
        }

        if ($user->id === Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'You cannot delete your own account.');
        }

        try {
            foreach ($user->uploads as $upload) {
                if (Storage::disk('public')->exists($upload->filepath)) {
                    Storage::disk('public')->delete($upload->filepath);
                }
            }

            $userName = $user->name;
            $user->delete();

            return redirect()->route('dashboard')->with('success', "User '{$userName}' and all their files have been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
}
