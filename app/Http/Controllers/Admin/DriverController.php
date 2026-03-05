<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    /**
     * Affiche le formulaire d'édition du profil chauffeur.
     * S'il n'existe pas encore, on affiche le formulaire vide (création).
     */
    public function edit()
    {
        $driver = Driver::first();
        return view('admin.driver.edit', compact('driver'));
    }

    /**
     * Enregistre ou met à jour le profil chauffeur.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nom'         => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'vehicule'    => ['nullable', 'string', 'max:100'],
            'tarif'       => ['nullable', 'string', 'max:255'],
            'zones'       => ['nullable', 'string', 'max:255'],
            'experience'  => ['nullable', 'string', 'max:100'],
            'telephone'   => ['nullable', 'string', 'max:20'],
            'email'       => ['nullable', 'email', 'max:150'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $driver = Driver::find(1) ?? new Driver();

        $driver->nom         = $request->nom;
        $driver->description = $request->description;
        $driver->vehicule    = $request->vehicule;
        $driver->tarif       = $request->tarif;
        $driver->zones       = $request->zones;
        $driver->experience  = $request->experience;
        $driver->telephone   = $request->telephone;
        $driver->email       = $request->email;

        // Gestion de la photo
        if ($request->hasFile('photo')) {
            if ($driver->photo && Storage::disk('public')->exists($driver->photo)) {
                Storage::disk('public')->delete($driver->photo);
            }
            $path = $request->file('photo')->store('driver', 'public');
            $driver->photo = $path;
        }

        // Suppression de la photo si demandé
        if ($request->boolean('remove_photo') && $driver->photo) {
            if (Storage::disk('public')->exists($driver->photo)) {
                Storage::disk('public')->delete($driver->photo);
            }
            $driver->photo = null;
        }

        $driver->save();

        return redirect()->route('admin.driver.edit')
            ->with('success', 'Profil chauffeur mis à jour avec succès.');
    }
}
