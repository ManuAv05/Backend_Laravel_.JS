<?php
namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::with('user')->get();
        return view('profiles.index', compact('profiles'));
    }

    public function create()
    {
        $users = User::all();
        return view('profiles.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'user_id' => 'required|exists:users,id|unique:profiles,user_id',
            'photo' => 'nullable|string'
        ]);

        Profile::create($request->all());

        return redirect()->route('profiles.index');
    }

    public function edit(Profile $profile)
    {
        $users = User::all();
        return view('profiles.edit', compact('profile', 'users'));
    }

    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'username' => 'required',
            'user_id' => 'required|exists:users,id|unique:profiles,user_id,' . $profile->id,
            'photo' => 'nullable|string'
        ]);

        $profile->update($request->all());

        return redirect()->route('profiles.index');
    }

    public function destroy(Profile $profile)
    {
        $profile->delete();
        return redirect()->route('profiles.index');
    }
}
