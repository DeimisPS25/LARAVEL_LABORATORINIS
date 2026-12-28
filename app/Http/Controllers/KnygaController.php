<?php

namespace App\Http\Controllers;

use App\Models\Knyga;
use Illuminate\Http\Request;

class KnygaController extends Controller
{
    public function index()
    {
        // Nuskaitome visus įrašus iš DB naudojant Model
        $knygos = Knyga::all();

        // Perduodame duomenis į View (resources/views/knygos.blade.php)
        return view('knygos', ['knygos' => $knygos]);
    }
}