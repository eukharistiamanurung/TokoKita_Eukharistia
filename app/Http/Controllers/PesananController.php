<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Riwayat Pesanan Customer
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pesanans = Pesanan::with('produk')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pesanan.index', compact('pesanans'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Pemesanan Produk
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->get();

        return view('pesanan.create', compact('produks'));
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Pesanan Baru
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'produk_id' => 'required|exists:produk,id',

            'jumlah' => 'required|integer|min:1'

        ]);

        $produk = Produk::findOrFail($request->produk_id);

        /*
        |--------------------------------------------------------------------------
        | Cek stok
        |--------------------------------------------------------------------------
        */

        if ($request->jumlah > $produk->stok) {

            return back()->with(

                'error',

                'Jumlah pesanan melebihi stok yang tersedia.'

            );

        }

        /*
        |--------------------------------------------------------------------------
        | Hitung Total Harga
        |--------------------------------------------------------------------------
        */

        $total = $produk->harga * $request->jumlah;

        /*
        |--------------------------------------------------------------------------
        | Simpan Pesanan
        |--------------------------------------------------------------------------
        */

        Pesanan::create([

            'user_id' => Auth::id(),

            'produk_id' => $produk->id,

            'jumlah' => $request->jumlah,

            'total_harga' => $total,

            'status' => 'Menunggu Pembayaran'

        ]);

        /*
        |--------------------------------------------------------------------------
        | Kurangi Stok
        |--------------------------------------------------------------------------
        */

        $produk->stok = $produk->stok - $request->jumlah;

        $produk->save();

        return redirect()

            ->route('pesanan.index')

            ->with(

                'success',

                'Pesanan berhasil dibuat.'

            );
    }
    /*
    |--------------------------------------------------------------------------
    | Halaman Admin - Semua Pesanan
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $pesanans = Pesanan::with(['user', 'produk'])
            ->latest()
            ->get();

        return view('pesanan.admin', compact('pesanans'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Status Pesanan
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Pembayaran,Diproses,Dikirim,Selesai'
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.pesanan')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
    public function exportPdf()
{
    $pesanans = Pesanan::with(['user','produk'])->get();

    $pdf = Pdf::loadView('pesanan.pdf', compact('pesanans'));

    return $pdf->download('Laporan_Pesanan.pdf');
}
}