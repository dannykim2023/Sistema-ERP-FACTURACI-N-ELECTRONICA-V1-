<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Obtener la empresa principal o instanciar una en memoria
        $company = Company::first() ?? new Company([
            'name' => 'Mi Empresa S.A.C.',
            'document_number' => '20123456789',
            'currency' => 'PEN',
            'tax_rate' => 18,
            'timezone' => 'America/Lima'
        ]);

        return view('modulos.settings.general.index', compact('company'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'general_manager' => 'nullable|string|max:255',
            'legal_representative' => 'nullable|string|max:255',
            'currency' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0',
            'timezone' => 'required|string|max:100',
        ]);

        $company = Company::first() ?? new Company();

        // Manejo de carga de archivo (logo)
        if ($request->hasFile('logo')) {
            // Eliminar logo viejo si existe
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo_path'] = $path;
        }

        unset($validated['logo']);

        $company->fill($validated);
        $company->save();

        return redirect()->route('settings.general.index')->with('success', 'Configuración de la empresa guardada correctamente.');
    }
}
