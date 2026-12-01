<?php

namespace App\Http\Controllers;
use Artesaos\SEOTools\Facades\SEOTools;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        SEOTools::setTitle('UMKM Web Kita - Jasa Pembuatan Website dan Solusi Digital');
        SEOTools::setDescription('UMKM Web Kita adalah platform yang menyediakan layanan pembuatan website untuk UMKM, membantu mereka meningkatkan kehadiran online dan mengembangkan bisnis mereka.');
        SEOTools::setCanonical('https://umkmweb-kita.com');

        return view('home');
    }
}
