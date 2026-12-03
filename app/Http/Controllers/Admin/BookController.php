<?php
namespace App\Http\Controllers\Admin;
class BookController
{
    public function index()
    {
        $books = [
            [
                'judul' => 'Pemrograman Laravel 10',
                'kategori' => 'Teknologi',
                'stok' => 12
            ],
            [
                'judul' => 'Belajar UI/UX Modern',
                'kategori' => 'Desain',
                'stok' => 8
            ]
        ];

        return view('admin.books.index');
    }
}