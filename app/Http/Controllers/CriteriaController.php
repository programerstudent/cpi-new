<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index()
    {
        $criterias = Criteria::paginate(10);
        return view('criterias.index', compact('criterias'));
    }

    public function create()
    {
        return view('criterias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:criterias,code',
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
        ], [], [
            'code' => 'Kode',
            'name' => 'Nama',
            'weight' => 'Bobot',
        ]);

        Criteria::create($request->all());
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criteria $criteria)
    {
        return view('criterias.edit', compact('criteria'));
    }

    public function update(Request $request, Criteria $criteria)
    {
        $request->validate([
            'code' => 'required|unique:criterias,code,' . $criteria->id,
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
        ], [], [
            'code' => 'Kode',
            'name' => 'Nama',
            'weight' => 'Bobot',
        ]);

        $criteria->update($request->all());
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Criteria $criteria)
    {
        $criteria->delete();
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }
}
