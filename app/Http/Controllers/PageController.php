<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Menampilkan halaman import statis (hanya tampilan)
     */
    public function showImportPage()
    {
        // 'admin.import_page' adalah nama file view yang akan kita buat
        return view('admin.import-database.import_page'); 
    }
}