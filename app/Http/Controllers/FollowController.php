<?php

namespace App\Http\Controllers;

use App\Models\Company;

class FollowController extends Controller
{
    public function toggle(Company $company)
    {
        $user = auth()->user();

        if ($user->isFollowing($company)) {
            $user->follows()->detach($company->id);
            $following = false;
        } else {
            $user->follows()->attach($company->id);
            $following = true;
        }

        if (request()->expectsJson()) {
            return response()->json([
                'following'       => $following,
                'followers_count' => $company->followers()->count(),
            ]);
        }

        return back();
    }
}
