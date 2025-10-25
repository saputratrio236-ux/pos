<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index(){
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        try {
            $request->validate([
                'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . ($id ?? 'NULL') . ',id',
                'deskripsi'     => 'required|max:100|min:10',
                'foto'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ], [
                'nama_kategori.required' => 'Nama Kategori harus diisi',
                'nama_kategori.unique'   => 'Nama Kategori sudah ada',
                'deskripsi.required'     => 'Deskripsi harus diisi',
                'deskripsi.max'          => 'Deskripsi maksimal 100 karakter',
                'deskripsi.min'          => 'Deskripsi minimal 10 karakter',
                'foto.image'             => 'File harus berupa gambar',
                'foto.mimes'             => 'Format foto tidak valid',
                'foto.max'               => 'Ukuran foto maksimal 2MB'
            ]);

            if ($id) {
                $kategori = Kategori::findOrFail($id);
                $kategori->nama_kategori = $request->nama_kategori;
                $kategori->slug = Str::slug($request->nama_kategori);
                $kategori->deskripsi = $request->deskripsi;
                if ($request->hasFile('foto')) {
                    if ($kategori->foto && Storage::disk('public')->exists($kategori->foto)) {
                        Storage::disk('public')->delete($kategori->foto);
                    }
                    $kategori->foto = $request->file('foto')->store('kategori', 'public');
                }

                $kategori->save();
                $message = 'Data berhasil diupdate';
            } else {
                $fotoPath = null;
                if ($request->hasFile('foto')) {
                    $fotoPath = $request->file('foto')->store('kategori', 'public');
                }

                Kategori::create([
                    'nama_kategori' => $request->nama_kategori,
                    'slug'          => Str::slug($request->nama_kategori),
                    'deskripsi'     => $request->deskripsi,
                    'foto'          => $fotoPath
                ]);
                $message = 'Data berhasil ditambahkan';
            }

            return redirect()->route('master-data.kategori.index')
                ->with('swal_success', $message);

        } catch (ValidationException $e) {
            $messages = implode('<br>', array_map(fn($arr) => implode('<br>', $arr), $e->errors()));
            return redirect()->back()->with('swal_error', $messages);
        }
    }

    public function destroy(String $id){
        $kategori = Kategori::findOrFail($id);
        if ($kategori->foto && Storage::disk('public')->exists($kategori->foto)) {
            Storage::disk('public')->delete($kategori->foto);
        }

        $kategori->delete();
        return redirect()->route('master-data.kategori.index')
            ->with('swal_success', 'Data Berhasil Dihapus');
    }
    public function update(Request $request, $id)
{
    try {
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $id,
            'deskripsi'     => 'required|max:100|min:10',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->slug = Str::slug($request->nama_kategori);
        $kategori->deskripsi = $request->deskripsi;

        if ($request->hasFile('foto')) {
            if ($kategori->foto && Storage::disk('public')->exists($kategori->foto)) {
                Storage::disk('public')->delete($kategori->foto);
            }
            $kategori->foto = $request->file('foto')->store('kategori', 'public');
        }

        $kategori->save();

        return redirect()->route('master-data.kategori.index')
            ->with('swal_success', 'Data berhasil diupdate');

    } catch (ValidationException $e) {
        $messages = implode('<br>', array_map(fn($arr) => implode('<br>', $arr), $e->errors()));
        return redirect()->back()->with('swal_error', $messages);
    }
}

}
