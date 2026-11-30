<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Muchlish Saputra';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
