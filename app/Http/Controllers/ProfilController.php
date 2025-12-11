<?php

namespace App\Http\Controllers;

use App\Models\profil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('admin.profil.index', compact('user'));
        }

        return view('user.profil.index', compact('user'));
    }

    public function update(Request $request, Profil $profil, $id)
{
    $request->validate([
        'foto_profil' => 'mimes:jpeg,png,jpg,svg,webp',
    ],[
        'foto_profil.mimes' => 'Foto harus berupa JPG/JPEG/PNG/SVG/WEBP'
    ]);

    $user = User::find($id);

    if ($request->hasFile('foto_profil')) {
        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $file = $request->file('foto_profil');
        $fileName = 'profil-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('foto_profil', $fileName, 'public');
        $user->foto_profil = 'foto_profil/' . $fileName;
    }

    $updateData = $user->save();

    if($updateData){
        return redirect()->route('user.profils.index')->with ('success', 'Foto profil berhasil diperbarui!');
    } else {
        return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
    }
}




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(profil $profil)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(profil $profil, $id)
    {

        $user = User::find($id);

        return view('user.profil.edit', compact('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(profil $profil)
    {
        //
    }
}
