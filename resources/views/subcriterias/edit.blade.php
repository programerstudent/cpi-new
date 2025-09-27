@php
    use App\Enum\Trend;
@endphp

@extends('layout')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Ubah Sub Kriteria</h2>

        <form class="space-y-4" method="POST" action="{{ route('criteria.subcriteria.update', [$criteria, $subcriteria]) }}">
            @method('PUT')
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode</label>
                <input type="text" name="code" value="{{ old('code') ?? $subcriteria->code }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Masukkan Kode">
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name') ?? $subcriteria->name }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Masukkan Nama">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bobot</label>
                <input type="text" name="weight" value="{{ old('weight') ?? $subcriteria->weight }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Masukkan Bobot">
                @error('weight')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Minimal</label>
                <input type="text" name="min" value="{{ old('min') ?? $subcriteria->min }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Masukkan Bobot">
                @error('min')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Maksimal</label>
                <input type="text" name="max" value="{{ old('max') ?? $subcriteria->max }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Masukkan Bobot">
                @error('max')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                <input type="text" name="unit" value="{{ old('unit') ?? $subcriteria->unit }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       placeholder="Masukkan Bobot">
                @error('unit')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tren</label>
                <select name="trend"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="" disabled {{ old('trend', $subcriteria->trend ?? '') === '' ? 'selected' : '' }}>
                        -- Pilih Trend --
                    </option>

                    <option value="{{ Trend::Positive->value }}"
                        {{ old('trend', $subcriteria->trend ?? '') == Trend::Positive->value ? 'selected' : '' }}>
                        Positif
                    </option>
                    <option value="{{ Trend::Negative->value }}"
                        {{ old('trend', $subcriteria->trend ?? '') == Trend::Negative->value ? 'selected' : '' }}>
                        Negatif
                    </option>
                </select>
                @error('trend')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" style="cursor: pointer;"
                        class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-2 px-4 rounded-lg font-semibold
                            hover:bg-blue-700 transition duration-300
                            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Simpan
                </button>

            </div>
        </form>
    </div>
@endsection
