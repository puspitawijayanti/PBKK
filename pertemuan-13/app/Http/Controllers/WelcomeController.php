<?php

namespace App\Http\Controllers;

class WelcomeController extends Controller
{
    public function beriSalam()
    {
        return view('hello', [
            'nama' => 'Puspita Wijayanti Kusuma',
            'nrp' => '5025241059',
            'kelas' => 'PBKK C',
        ]);
    }
}
