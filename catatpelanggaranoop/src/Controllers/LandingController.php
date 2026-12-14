<?php
namespace App\Controllers;

class LandingController
{
    public function index()
    {
        \render('Landing/home', ['activePage' => 'home']);
    }

    public function tentang()
    {
        \render('Landing/tentang', ['activePage' => 'tentang']);
    }

    public function fitur()
    {
        \render('Landing/fitur', ['activePage' => 'fitur']);
    }

    public function caraKerja()
    {
        \render('Landing/cara-kerja', ['activePage' => 'cara-kerja']);
    }

    public function kontak()
    {
        \render('Landing/kontak', ['activePage' => 'kontak']);
    }

    public function tataTertib()
    {
        \render('Landing/tata-tertib', ['activePage' => 'tata-tertib']);
    }
}
