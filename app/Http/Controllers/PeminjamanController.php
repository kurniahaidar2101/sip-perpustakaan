<?php
namespace App\Http\Controllers\Admin;

class PeminjamanController
{
    public function index()
    {
        return view('admin.borrowings.index');
    }
}