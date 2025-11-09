<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
        public function index()
    {
        return view('profile.index');
    }
    
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Máximo 2MB
        ]);

        $user = Auth::user();

        // Si ya tiene una foto anterior, la borramos
        if ($user->photo) {
            Storage::disk('public')->delete('users/' . $user->photo);
        }

        // Subir nueva foto
        $photoName = time() . '.' . $request->photo->extension();
        $request->photo->storeAs('users', $photoName, 'public');

        // Actualizar en base de datos
        $user->photo = $photoName;
        $user->save();

        return redirect()->route('panel')->with('success', '¡Foto actualizada exitosamente!');
    
    }
}
