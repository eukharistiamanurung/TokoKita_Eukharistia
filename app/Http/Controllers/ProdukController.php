<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    public function index()
    {
        $data_produk = Produk::all();

        return view('produk.index', compact('data_produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_produk' => 'required|string|min:3|max:255',
            'harga' => 'required|numeric|min:1000',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request
                ->file('gambar')
                ->store('produk', 'public');
        }

        Produk::create($validatedData);

        return redirect('/produk')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_produk' => 'required|string|min:3|max:255',
            'harga' => 'required|numeric|min:1000',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $produk = Produk::findOrFail($id);

        if ($request->hasFile('gambar')) {

            if ($produk->gambar) {
                Storage::disk('public')
                    ->delete($produk->gambar);
            }

            $validatedData['gambar'] = $request
                ->file('gambar')
                ->store('produk', 'public');
        }

        $produk->update($validatedData);

        return redirect('/produk')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar) {
            Storage::disk('public')
                ->delete($produk->gambar);
        }

        $produk->delete();

        return redirect('/produk')
            ->with('success', 'Produk berhasil dihapus');
    }

    public function exportPdf()
    {
        $data_produk = Produk::all();

        $pdf = Pdf::loadView(
            'produk.pdf',
            compact('data_produk')
        );

        return $pdf->download('laporan_produk.pdf');
    }
}