<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings');
    }

    public function update(Request $request)
    {
        // TODO: Sauvegarder selon $request->input('section')
        return redirect()->route('admin.settings')
            ->with('success', 'Paramètres enregistrés.');
    }
}
