<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Obat;
use App\Models\KategoriObat;
use App\Models\Transaksi;
use App\Models\Pasien;
use App\Models\Pemasok;
use App\Models\Pengeluaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalObat = Obat::count();
        $totalStok = Obat::sum('stok');
        $totalKategori = KategoriObat::count();
        $totalPasien = Schema::hasTable('pasiens') ? Pasien::count() : 0;
        $totalPemasok = Schema::hasTable('pemasoks') ? Pemasok::count() : 0;

        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_harga');
        $pendapatanHariIni = Transaksi::whereDate('created_at', today())->sum('total_harga');
        $totalPengeluaran = Schema::hasTable('pengeluarans') ? Pengeluaran::sum('nominal') : 0;

        $obatMenipis = Schema::hasColumn('obats', 'buffer_stok')
            ? Obat::whereColumn('stok', '<=', 'buffer_stok')->orderBy('stok', 'asc')->get()
            : Obat::where('stok', '<=', 20)->orderBy('stok', 'asc')->get();

        $obatKadaluarsa = Schema::hasColumn('obats', 'tanggal_kadaluarsa')
            ? Obat::whereNotNull('tanggal_kadaluarsa')
                ->whereDate('tanggal_kadaluarsa', '<=', now()->addMonths(3))
                ->orderBy('tanggal_kadaluarsa', 'asc')
                ->get()
            : collect();

        $transaksiTerbaru = Transaksi::with('obat')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalObat',
            'totalStok',
            'totalKategori',
            'totalPasien',
            'totalPemasok',
            'totalTransaksi',
            'totalPendapatan',
            'pendapatanHariIni',
            'totalPengeluaran',
            'obatMenipis',
            'obatKadaluarsa',
            'transaksiTerbaru'
        ));
    }
}