<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

use Laravel\Sanctum\PersonalAccessToken;

class AdminController extends Controller
{
    
    public function index()
    {
        // Get the currently logged-in admin
        $admin = Auth::guard('admin')->user(); 

        return view('pages.dashboard', compact('admin'));
    }

    public function showLoginForm() {
        return view('login');  
    }

    public function login(Request $request) {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    /*
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        } */

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
     
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }


    public function editProfile()
    {
        // Explicitly use the admin guard
        return view('pages.profile.edit', [
            'user' => Auth::guard('admin')->user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        // Explicitly use the admin guard to get the user
        $user = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Change 'users' to 'admins' (or whatever your table name is)
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('admins')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }


    public function PersonalAccessTokens()
    {
        
        // Retrieve paginated personal access tokens from the Sanctum core model
        $tokens = PersonalAccessToken::orderBy('created_at', 'desc')->paginate(15);

        $plainTextToken = $token->plainTextToken;
    
        return view('pages.settings.accesstokens', compact('plainTextToken'));
        
    }

   

    public function PersonalDestroyTokens($id)
    {
        // Find the token by the ID passed through the route parameter
        $token = PersonalAccessToken::findOrFail($id);

        // Revoke the token
        $token->delete();

        // Redirect back to the index page with a success flash message
        return redirect()->route('settings.accesstokens')
                        ->with('danger', 'API Access Token has been successfully revoked!');
    }
}