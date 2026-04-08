<?php

namespace App\Controllers;

class Halo extends BaseController
{
    public function index()
    {
        // Mengirim data ke View
        $data['judul'] = "Halaman Tugas CodeIgniter";
        $data['isi']   = "Halo! Ini adalah penerapan konsep Controller dan View.";
        
        return view('halaman_view', $data);
    }
}