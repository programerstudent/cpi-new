@extends('layout')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Data Penilaian</h2>
            <div class="flex space-x-2">
                <a href="" class="bg-blue-100 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-200 transition duration-300">
                    <i class="fas fa-list mr-1"></i> Proses Perangkingan
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tempat Wisata</th>
                        @foreach ($criterias as $criteria)
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $criteria->code }}</th>
                        @endforeach
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($attractions as $attraction)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $attraction->name }}</td>
                            @foreach ($criterias as $criteria)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                </td>
                            @endforeach
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('score.edit', $attraction->id) }}" class="bg-green-100 text-green-600 px-3 py-2 mr-1 rounded-lg hover:bg-green-200 transition duration-300">
                                    <i class="fas fa-edit"></i> Nilai
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $criterias->count() + 2 }}" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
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