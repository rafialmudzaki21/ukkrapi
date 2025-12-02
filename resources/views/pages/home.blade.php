@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg text-white p-8 mb-12">
    <h2 class="text-4xl font-bold mb-4">Selamat Datang di Garuda Hustler</h2>
    <p class="text-lg">Unit Basket SMK NEGERI 1 GARUT - Membangun Generasi Pemenang</p>
</div>

<!-- Featured Section -->
<div class="grid md:grid-cols-3 gap-8 mb-12">
    <!-- Featured Players -->
    <div>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Pemain Unggulan</h3>
        <div class="space-y-4">
            @forelse($members as $member)
            <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">
                        #{{ $member->jersey_number }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $member->player_name }}</p>
                        <p class="text-sm text-gray-500">{{ $member->position }}</p>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-500">Belum ada pemain terdaftar</p>
            @endforelse
        </div>
        <a href="{{ route('members.index') }}" class="inline-block mt-4 text-orange-600 hover:text-orange-700 font-semibold">
            Lihat Semua Pemain →
        </a>
    </div>

    <!-- Latest Matches -->
    <div>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Pertandingan Terbaru</h3>
        <div class="space-y-4">
            @forelse($matches as $match)
            <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
                <p class="font-semibold text-gray-800">{{ $match->opponent }}</p>
                <p class="text-lg font-bold text-orange-600 mt-2">
                    {{ $match->score_us }} - {{ $match->score_them }}
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    {{ \Carbon\Carbon::parse($match->match_date)->format('d M Y') }}
                </p>
                <div class="mt-2">
                    @if($match->result === 'W')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Menang</span>
                    @elseif($match->result === 'L')
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold">Kalah</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">Seri</span>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-gray-500">Belum ada pertandingan</p>
            @endforelse
        </div>
        <a href="{{ route('matches.index') }}" class="inline-block mt-4 text-orange-600 hover:text-orange-700 font-semibold">
            Lihat Semua Pertandingan →
        </a>
    </div>

    <!-- Photo Gallery Preview -->
    <div>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Galeri</h3>
        <div class="grid grid-cols-2 gap-3">
            @forelse($galleries->take(4) as $photo)
            <div class="bg-gray-300 h-32 rounded-lg overflow-hidden hover:shadow-lg transition">
                @if($photo->image_path)
                    <img src="{{ Storage::url($photo->image_path) }}" alt="{{ $photo->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-600 text-sm">
                        {{ $photo->title }}
                    </div>
                @endif
            </div>
            @empty
            <p class="text-gray-500 col-span-2">Belum ada foto</p>
            @endforelse
        </div>
        <a href="{{ route('gallery.index') }}" class="inline-block mt-4 text-orange-600 hover:text-orange-700 font-semibold">
            Lihat Galeri Lengkap →
        </a>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-white rounded-lg shadow-lg p-8">
    <h3 class="text-2xl font-bold text-gray-800 mb-6">Statistik</h3>
    <div class="grid md:grid-cols-4 gap-6">
        <div class="text-center">
            <p class="text-4xl font-bold text-orange-600">{{ $members->count() }}</p>
            <p class="text-gray-600">Total Pemain</p>
        </div>
        <div class="text-center">
            <p class="text-4xl font-bold text-green-600">{{ $matches->where('result', 'W')->count() }}</p>
            <p class="text-gray-600">Kemenangan</p>
        </div>
        <div class="text-center">
            <p class="text-4xl font-bold text-red-600">{{ $matches->where('result', 'L')->count() }}</p>
            <p class="text-gray-600">Kekalahan</p>
        </div>
        <div class="text-center">
            <p class="text-4xl font-bold text-yellow-600">{{ $galleries->count() }}</p>
            <p class="text-gray-600">Foto</p>
        </div>
    </div>
</div>
@endsection
