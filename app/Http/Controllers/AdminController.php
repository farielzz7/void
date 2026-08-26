<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    /**
     * Muestra el panel de administración VOID POS.
     */
    public function index()
    {
        return view('admin');
    }
}
