<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['company', 'follows'])
            ->latest()
            ->paginate(25);

        return view('admin.users.index', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kendi admin durumunuzu değiştiremezsiniz.');
        }

        $user->update(['is_admin' => !$user->is_admin]);

        $msg = $user->is_admin ? "{$user->name} admin yapıldı." : "{$user->name} admin yetkisi kaldırıldı.";
        return back()->with('success', $msg);
    }
}
