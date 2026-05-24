<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(string $slug)
    {
        $condo = app('condo');
        return view('app.settings.index', compact('condo'));
    }

    public function update(Request $request, string $slug)
    {
        $condo = app('condo');

        $data = $request->validate([
            'name'          => 'required|string|max:120',
            'address'       => 'nullable|string|max:200',
            'city'          => 'nullable|string|max:80',
            'state'         => 'nullable|string|max:2',
            'zipcode'       => 'nullable|string|max:9',
            'cnpj'          => 'nullable|string|max:18',
            'phone'         => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:120',
            'primary_color' => 'nullable|string|max:7',
            'logo_url'      => 'nullable|url|max:500',
        ]);

        $condo->update($data);

        return back()->with('success', 'Configurações salvas com sucesso.');
    }
}
