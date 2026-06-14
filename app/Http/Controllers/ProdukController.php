<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private function getProdukQuery()
    {
        return Auth::user()->role === 'admin' 
            ? Produk::query() 
            : Produk::where('user_id', Auth::id());
    }

    private function viewPath($path)
    {
        return Auth::user()->role . '.produk.' . $path;
    }

    // Fungsi untuk mendapatkan nama rute yang benar berdasarkan role
    private function getRouteName($name)
    {
        return Auth::user()->role . '.produk.' . $name;
    }

    public function index()
    {
        $produk = $this->getProdukQuery()->get();
        return view($this->viewPath('index'), compact('produk'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view($this->viewPath('create'), compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $fileName = time() . '_' . $request->foto->getClientOriginalName();
            $request->foto->storeAs('produk', $fileName, 'public');
            $data['foto'] = $fileName;
        }

        Produk::create($data);

        // Menggunakan rute dinamis agar sesuai dengan role (admin atau seller)
        return redirect()->route($this->getRouteName('index'))->with('success', 'Produk berhasil disimpan.');
    }

    public function edit($id)
    {
        $produk = $this->getProdukQuery()->findOrFail($id);
        $kategoris = Kategori::all();
        return view($this->viewPath('edit'), compact('produk', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $produk = $this->getProdukQuery()->findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::delete('public/produk/' . $produk->foto);
            }
            $fileName = time() . '_' . $request->foto->getClientOriginalName();
            $request->foto->storeAs('produk', $fileName, 'public');
            $data['foto'] = $fileName;
        }

        $produk->update($data);

        return redirect()->route($this->getRouteName('index'))->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = $this->getProdukQuery()->findOrFail($id);
        
        if ($produk->foto) {
            Storage::delete('public/produk/' . $produk->foto);
        }
        
        $produk->delete();

        return redirect()->route($this->getRouteName('index'))->with('success', 'Produk berhasil dihapus.');
    }

    public function customerIndex()
    {
        $produk = Produk::all();
        return view('customer.produk.customer', compact('produk'));
    }
    public function keranjang()
{
    return view(
        'customer.keranjang.index'
    );
}
public function checkout()
{
    return view(
        'customer.checkout.index'
    );
}

}