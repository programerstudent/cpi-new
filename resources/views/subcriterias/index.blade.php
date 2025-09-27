@extends('layout')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Data Sub Kriteria ({{ $criteria->name }})</h2>
            <div class="flex space-x-2">
                <a href="{{ route('criteria.subcriteria.create', $criteria) }}" class="bg-blue-100 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-200 transition duration-300">
                    <i class="fas fa-plus mr-1"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($subcriterias as $subcriteria)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"">{{ $subcriteria->code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $subcriteria->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $subcriteria->weight ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 flex space-x-3">
                                <a href="{{ route('criteria.subcriteria.edit', [$criteria, $subcriteria]) }}"
                                    class="bg-green-100 text-green-600 px-3 py-2 mr-1 rounded-lg hover:bg-green-200 transition duration-300">
                                    <i class="fas fa-edit"></i> Ubah
                                </a>

                                <form action="{{ route('criteria.subcriteria.destroy', [$criteria, $subcriteria]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"  style="cursor: pointer;"
                                        onclick="return confirm('Yakin ingin menghapus {{ $subcriteria->name }}?')"
                                        class="bg-red-100 text-red-600 px-3 py-2 rounded-lg hover:bg-red-200 transition duration-300">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                Belum ada data.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $subcriterias->links() }}
        </div>
    </div>
@endsection