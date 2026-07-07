<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Buku;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ==========================
        // Dashboard Admin Produk
        // ==========================
        if ($user->role == 'admin_produk') {

            $totalProduk = Produk::count();
            $totalBuku = Buku::count();
            $totalPesanan = Pesanan::count();

            $totalCustomer = User::where('role', 'customer_produk')->count();

            $totalPendapatan = Pesanan::where('status', 'Selesai')
                ->sum('total_harga');

            $pesananTerbaru = Pesanan::with(['user','produk'])
                ->latest()
                ->take(5)
                ->get();

            $stokMenipis = Produk::where('stok','<=',5)->get();

            return view('dashboard.admin', compact(
                'totalProduk',
                'totalBuku',
                'totalPesanan',
                'totalCustomer',
                'totalPendapatan',
                'pesananTerbaru',
                'stokMenipis'
            ));
        }

        // ==========================
        // Dashboard Customer
        // ==========================
        if ($user->role == 'customer_produk') {

            $pesananSaya = Pesanan::where('user_id',$user->id)->count();

            $totalProduk = Produk::count();

            $totalBelanja = Pesanan::where('user_id',$user->id)
                ->sum('total_harga');

            $pesananTerbaru = Pesanan::with('produk')
                ->where('user_id',$user->id)
                ->latest()
                ->take(5)
                ->get();

            $produkTerbaru = Produk::latest()
                ->take(6)
                ->get();

            return view('dashboard.customer', compact(
                'pesananSaya',
                'totalProduk',
                'totalBelanja',
                'pesananTerbaru',
                'produkTerbaru'
            ));
        }

        // ==========================
        // Dashboard Pustakawan
        // ==========================
        if ($user->role == 'pustakawan') {

            $totalBuku = Buku::count();

            $totalAnggota = User::where('role','anggota')->count();

            return view('dashboard.pustakawan', compact(
                'totalBuku',
                'totalAnggota'
            ));
        }

        // ==========================
        // Dashboard Anggota
        // ==========================
        if ($user->role == 'anggota') {

            $totalBuku = Buku::count();

            $bukuTerbaru = Buku::latest()
                ->take(5)
                ->get();

            return view('dashboard.anggota', compact(
                'totalBuku',
                'bukuTerbaru'
            ));
        }

        abort(403);
    }
}