<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\Subcriteria;
use Illuminate\Http\Request;

class SubcriteriaController extends Controller
{
    public function index(Criteria $criteria)
    {
        $subcriterias = Subcriteria::where('criteria_id', $criteria->id)->paginate(10);
        return view('subcriterias.index', compact('criteria', 'subcriterias'));
    }

    public function create(Criteria $criteria)
    {
        return view('subcriterias.create', compact('criteria'));
    }

    public function store(Request $request, Criteria $criteria)
    {
        $request->validate([
            'code' => 'required|unique:subcriterias,code',
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
            'min' => 'required|numeric|min:0',
            'max' => 'required|numeric|min:0',
            'unit' => 'required',
            'trend' => 'required|in:0,1',
        ], [], [
            'code' => 'Kode',
            'name' => 'Nama',
            'weight' => 'Bobot',
            'min' => 'Nilai Minimal',
            'max' => 'Nilai Maksimal',
            'unit' => 'Unit',
            'trend' => 'Tren',
        ]);

        Subcriteria::create([
            'criteria_id' => $criteria->id,
            'code' => $request->code,
            'name' => $request->name,
            'weight' => $request->weight,
            'min' => $request->min,
            'max' => $request->max,
            'unit' => $request->unit,
            'trend' => $request->trend,
        ]);

        return redirect()->route('criteria.subcriteria.index', $criteria)
                         ->with('success', 'Subkriteria berhasil ditambahkan.');
    }

    public function edit(Criteria $criteria, Subcriteria $subcriteria)
    {
        return view('subcriterias.edit', compact('criteria', 'subcriteria'));
    }

    public function update(Request $request, Criteria $criteria, Subcriteria $subcriteria)
    {
        $request->validate([
            'code' => 'required|unique:subcriterias,code,' . $subcriteria->id,
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
            'min' => 'required|numeric|min:0',
            'max' => 'required|numeric|min:0',
            'unit' => 'required',
            'trend' => 'required|in:0,1',
        ], [], [
            'code' => 'Kode',
            'name' => 'Nama',
            'weight' => 'Bobot',
            'min' => 'Nilai Minimal',
            'max' => 'Nilai Maksimal',
            'unit' => 'Unit',
            'trend' => 'Tren',
        ]);

        $subcriteria->update($request->all());
        return redirect()->route('criteria.subcriteria.index', $criteria)
                         ->with('success', 'Subkriteria berhasil diperbarui.');
    }

    public function destroy(Criteria $criteria, Subcriteria $subcriteria)
    {
        $subcriteria->delete();
        return redirect()->route('criteria.subcriteria.index', $criteria)
                         ->with('success', 'Subkriteria berhasil dihapus.');
    }
}
