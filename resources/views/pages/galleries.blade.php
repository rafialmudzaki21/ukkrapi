@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="mb-8">
    <h2 class="text-4xl font-bold text-gray-800 mb-2">Galeri Foto</h2>
    <p class="text-gray-600">Dokumentasi aktivitas tim Garuda Hustler</p>
</div>

<!-- Gallery Grid -->
<div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($galleries as $photo)
    <div class="group bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1 cursor-pointer">
        <div class="relative bg-gray-300 h-56 overflow-hidden">
            @if($photo->image_path)
                <img src="{{ Storage::url($photo->image_path) }}" 
                     alt="{{ $photo->title }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-400 to-gray-500">
                    <p class="text-white text-center px-4 font-semibold">{{ $photo->title }}</p>
                </div>
            @endif
            
            <!-- Overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-end p-4">
                <div class="text-white opacity-0 group-hover:opacity-100 transition">
                    @if($photo->event_type)
                    <span class="inline-block bg-orange-600 px-3 py-1 rounded text-xs font-semibold mb-2">
                        {{ ucfirst($photo->event_type) }}
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info -->
        <div class="p-4">
            <h3 class="font-bold text-gray-800 text-lg mb-2 line-clamp-2">{{ $photo->title }}</h3>
            
            @if($photo->description)
            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $photo->description }}</p>
            @endif

            <div class="flex items-center justify-between text-xs text-gray-500">
                <span>{{ $photo->created_at->format('d M Y') }}</span>
                @if($photo->event_type)
                <span class="text-orange-600 font-semibold">{{ ucfirst($photo->event_type) }}</span>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="text-center py-12 bg-gray-50 rounded-lg">
            <p class="text-gray-500 text-lg">Belum ada foto di galeri</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $galleries->links() }}
</div>
@endsection
