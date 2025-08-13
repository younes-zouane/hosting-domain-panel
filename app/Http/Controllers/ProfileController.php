<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\Client;
use App\Models\Category;
use App\Models\Activity;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
public function edit(Request $request)
{
    $user = $request->user();
    $client = null;
    
    if ($user->hasRole('client')) {
        $client = Client::with(['category', 'activity'])
                      ->where('user_id', $user->id)
                      ->first();
    }

    // Correct way to get distinct categories
    $categories = Category::orderBy('name')->get(['name', 'id']);

    // Correct way to get distinct activities
    $activities = Activity::orderBy('name')->get(['name', 'id']);

    return view('profile.edit', [
        'user' => $user,
        'client' => $client,
        'categories' => $categories,
        'activities' => $activities,
    ]);
}

    /**
     * Update the user's profile information.
     */
public function update(Request $request)
{
    $user = $request->user();

    $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    ];

    if ($user->hasRole('client')) {
        $rules = array_merge($rules, [
            'address' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'activity_id' => 'required|exists:activities,id',
        ]);
    }

    $validated = $request->validate($rules);

    // Update user
    $user->update([
        'name' => $validated['name'],
        'email' => $validated['email'],
    ]);

    // If client, update client table too
    if ($user->hasRole('client')) {
        $client = Client::where('user_id', $user->id)->first();
        $client->update([
            'address' => $validated['address'],
            'category_id' => $validated['category_id'],
            'activity_id' => $validated['activity_id'],
        ]);
    }

    return back()->with('status', 'profile-updated');
}


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
