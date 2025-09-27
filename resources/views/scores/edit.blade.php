@php
    use App\Enum\Trend;
@endphp

@extends('layout')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Penilaian {{ $attraction->name }}
    </h2>

    <form class="space-y-6" method="POST" action="{{ route('score.store') }}">
        @csrf

        <input type="hidden" name="attraction_id" value="{{ $attraction->id }}">

        @forelse ($criterias as $criteria)
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">
                    {{ $criteria->code }} - {{ $criteria->name }}
                </h3>

                <div
                    x-data="{
                        scores: @json(old('scores', [])),
                        normalize(value, min, max, trend = {{ Trend::Positive->value }}) {
                            if (value === undefined || value === null || value === '') return null;
                            value = Number(value);
                            if (trend == {{ Trend::Positive->value }}) {
                                // higher is better
                                 return (((value - min) / (max - min)) * 100).toFixed(2);
                            } else {
                                // lower is better
                                return (((max - value) / (max - min)) * 100).toFixed(2);
                            }
                        },
                        cpi(subs) {
                            let total = 0;
                            let totalWeight = 0;

                            subs.forEach(sc => {
                                let norm = this.normalize(this.scores[sc.id], sc.min, sc.max, sc.trend);
                                if (norm != null && !isNaN(norm)) {
                                    total += Number(norm) * sc.weight;
                                    totalWeight += sc.weight;
                                }
                            });

                            return totalWeight ? (total / totalWeight).toFixed(2) : 0;
                        }
                    }"
                    class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($criteria->subcriterias as $subcriteria)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ $subcriteria->code }} - {{ $subcriteria->name }} ({{ $subcriteria->unit }})
                                <span class="ml-2 text-sm text-gray-500">
                                    ({{ $subcriteria->trend === Trend::Positive->value ? 'Positif' : 'Negatif' }})
                                </span>
                            </label>
                            <input
                                type="number"
                                min="{{ $subcriteria->min }}"
                                max="{{ $subcriteria->max }}"
                                x-model="scores[{{ $subcriteria->id }}]"
                                value="{{ old("scores.$subcriteria->id") }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg
                                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                required
                            >
                            <input
                                type="hidden"
                                name="scores[{{ $subcriteria->id }}]"
                                :value="normalize(scores[{{ $subcriteria->id }}], {{ $subcriteria->min }}, {{ $subcriteria->max }}, '{{ $subcriteria->trend }}')"
                            >
                            <span class="text-sm text-gray-500">
                                Rentang: {{ $subcriteria->min }} - {{ $subcriteria->max }}
                            </span>
                            @error("scores.$subcriteria->id")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="col-span-2 mt-4 p-3 bg-gray-100 rounded">
                        <h3 class="font-semibold text-gray-700">
                            CPI (Weighted Average of Normalized Scores)
                        </h3>
                        <p class="text-lg text-green-700 font-bold">
                            <span x-text="cpi([
                                @foreach ($criteria->subcriterias as $subcriteria)
                                    { id: {{ $subcriteria->id }}, min: {{ $subcriteria->min }}, max: {{ $subcriteria->max }}, trend: '{{ $subcriteria->trend }}', weight: {{ $subcriteria->weight }} }@if(!$loop->last),@endif
                                @endforeach
                            ])"></span>
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Tidak ada kriteria tersedia.</p>
        @endforelse

        <div class="mt-6">
            <button type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Simpan Penilaian
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>

    </script>
@endpush