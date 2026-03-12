<?php

namespace App\Http\Controllers\Central;

use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TenantController extends Controller
{
    public function store(Request $request)
    {
        

        $empresa = 'daviviendda1';

        // Crear tenant
        $tenant = Tenant::create([
            'id' => $empresa
        ]);

        // Dominio empresa (APP)
        $tenant->domains()->create([
            'domain' => "app.$empresa"
        ]);

        // Dominio clientes
        $tenant->domains()->create([
            'domain' => "$empresa"
        ]);

        return response()->json([
            'message' => 'Tenant creado correctamente',
            'tenant' => $tenant
        ]);
    }
}
