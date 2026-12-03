<?php
namespace App\Http\Controllers\Admin;

class AnggotaController
{
    public function index()
    {
        return view('admin.members.index');
    }
}