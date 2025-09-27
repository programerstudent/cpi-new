<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use Illuminate\Http\Request;

class AttractionController extends Controller
{
    public function index()
    {
        $attractions = Attraction::paginate(10);
        return view('attractions.index', compact('attractions'));
    }

    public function create()
    {
        return view('attractions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:attractions,code',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
        ], [], [
            'code' => 'Kode',
            'name' => 'Nama',
            'phone' => 'Telepon',
            'email' => 'Email',
            'address' => 'Alamat',
        ]);

        Attraction::create($request->all());
        return redirect()->route('attraction.index')->with('success', 'Tempat wisata berhasil ditambahkan.');
    }

    public function edit(Attraction $attraction)
    {
        return view('attractions.edit', compact('attraction'));
    }

    public function update(Request $request, Attraction $attraction)
    {
        $request->validate([
            'code' => 'required|unique:attractions,code,' . $attraction->id,
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
        ], [], [
            'code' => 'Kode',
            'name' => 'Nama',
            'phone' => 'Telepon',
            'email' => 'Email',
            'address' => 'Alamat',
        ]);

        $attraction->update($request->all());
        return redirect()->route('attraction.index')->with('success', 'Tempat wisata berhasil diubah.');
    }

    public function destroy(Attraction $attraction)
    {
        $attraction->delete();
        return redirect()->route('attraction.index')->with('success', 'Tempat wisata berhasil dihapus.');
    }
}
