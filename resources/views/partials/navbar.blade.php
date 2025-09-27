<nav class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white shadow-lg">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center space-x-2">
                <i class="fas fa-chart-line text-2xl"></i>
                <span class="text-xl font-bold">DataDashboard</span>
            </div>

            <div class="hidden md:flex space-x-8">
                <a href="{{ route('score.index') }}" class="hover:text-blue-200 transition duration-300">
                    <i class="fas fa-table mr-1"></i> Penilaian
                </a>
                <a href="{{ route('criteria.index') }}" class="hover:text-blue-200 transition duration-300">
                    <i class="fas fa-chart-bar mr-1"></i> Kriteria
                </a>
                <a href="{{ route('attraction.index') }}" class="hover:text-blue-200 transition duration-300">
                    <i class="fas fa-list mr-1"></i> Tempat Wisata
                </a>
            </div>
        </div>
    </div>
</nav>