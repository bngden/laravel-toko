<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\barang;

class BarangController extends Controller
{
    public function create()
    {
        // Ambil semua data kategori untuk ditampilkan di dropdown form
        $barangs = barang::latest()->get();
        return view('barang.tambah', compact('barangs'));
    }
    public function store(Request $request)
    {
        // 1. Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
     
            'qty' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0|gte:harga_beli', 
        ]);
        $validatedData['id_kategori'] = 1;

        // 2. Simpan data ke database
        Barang::create($validatedData);

        // 3. Redirect kembali ke halaman form dengan pesan sukses
        return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
    }
    public function edit(barang $barang) // <-- Route Model Binding
    {
        // $barang sudah otomatis berisi data barang yang akan diedit
       // $kategoris = Kategori::all(); // Tetap perlukan data kategori untuk dropdown
        
        // Kirim ke view 'barang.edit'
        return view('barang.edit', compact('barang',));
    }
    public function update(Request $request, barang $barang)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string|max:255',
            // 'id_kategori' => 'required|exists:kategori,id',
            'qty' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0|gte:harga_beli',
        ]);

        // Update data barang
        $barang->update($request->all());

        // Redirect kembali ke halaman 'tambah' (yang ada listnya)
        return redirect()->route('barang.create')->with('success', 'Barang berhasil diperbarui!');
    }
    public function destroy(barang $barang)
    {
        try {
            // Hapus data barang
            $barang->delete();
            return redirect()->route('barang.create')->with('success', 'Barang berhasil dihapus!');

        } catch (\Exception $e) {
            // Tangani jika ada error (misal, foreign key constraint)
            return redirect()->route('barang.create')->with('error', 'Gagal menghapus barang.');
        }
    }
}
