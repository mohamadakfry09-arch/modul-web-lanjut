<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
{
    $mahasiswas = \App\Models\Mahasiswa::latest()->get();
    return view('welcome_mahasiswa', compact('mahasiswa'));
}

}
