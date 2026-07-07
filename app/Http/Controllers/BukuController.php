<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|min:5',
            'pengarang' => 'required|regex:/^[A-Za-z\s]+$/',
            'tahun_terbit' => 'required|numeric|min:1900|max:2026',
            'sinopsis' => 'required',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $coverPath = null;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('cover-buku', 'public');
        }

        Buku::create([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'tahun_terbit' => $request->tahun_terbit,
            'sinopsis' => $request->sinopsis,
            'cover' => $coverPath
        ]);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Berhasil menambahkan buku!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|min:5',
            'pengarang' => 'required|regex:/^[A-Za-z\s]+$/',
            'tahun_terbit' => 'required|numeric|min:1900|max:2026',
            'sinopsis' => 'required',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $buku = Buku::findOrFail($id);

        $coverPath = $buku->cover;

        if ($request->hasFile('cover')) {

            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }

            $coverPath = $request->file('cover')->store('cover-buku', 'public');
        }

        $buku->update([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'tahun_terbit' => $request->tahun_terbit,
            'sinopsis' => $request->sinopsis,
            'cover' => $coverPath
        ]);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Berhasil mengubah buku!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Berhasil menghapus buku!');
    }

    public function exportPdf()
    {
        $bukus = Buku::all();

        $pdf = Pdf::loadView('buku.pdf', compact('bukus'));

        return $pdf->download('laporan_buku.pdf');
    }
}