<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityTestController extends Controller
{
    public function index(Request $request)
    {
        // ❌ VULNERABILIDAD 1: Credenciales Hardcodeadas (Secret API Key expuesta)
        $api_key = "sk_live_51Nxabc123XYZ_SecretTokenQueNoDeberiaEstarAca";
        
        // Simulación de uso de la clave...
        $username = $request->input('user');

        // ❌ VULNERABILIDAD 2: SQL Injection Clásico
        // Estamos concatenando directamente lo que manda el usuario por URL ($username) 
        // a la consulta de la base de datos sin usar bindings (binding sería usar ? o nombres).
        $results = DB::select("SELECT * FROM users WHERE name = '" . $username . "'");

        return response()->json([
            'status' => 'success',
            'data' => $results
        ]);
    }
}