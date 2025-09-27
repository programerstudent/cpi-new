@extends('layout')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Data Tempat Wisata</h2>
            <div class="flex space-x-2">
                <a href="{{ route('attraction.create') }}" class="bg-blue-100 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-200 transition duration-300">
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($attractions as $attraction)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"">{{ $attraction->code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $attraction->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $attraction->phone ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $attraction->email ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $attraction->address ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 flex space-x-3">
                                <a href="{{ route('attraction.edit', $attraction) }}"
                                    class="bg-green-100 text-green-600 px-3 py-2 mr-1 rounded-lg hover:bg-green-200 transition duration-300">
                                    <i class="fas fa-edit"></i> Ubah
                                </a>

                                <form action="{{ route('attraction.destroy', $attraction) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"  style="cursor: pointer;"
                                        onclick="return confirm('Yakin ingin menghapus {{ $attraction->name }}?')"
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
            {{ $attractions->links() }}
        </div>
    </div>
@endsection