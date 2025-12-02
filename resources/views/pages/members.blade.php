@extends('layouts.app')

@section('title', 'Daftar Pemain')

@section('content')
<div class="mb-8">
    <h2 class="text-4xl font-bold text-gray-800 mb-2">Daftar Pemain</h2>
    <p class="text-gray-600">Tim Garuda Hustler SMK NEGERI 1 GARUT</p>
</div>

<!-- Filter by Position -->
<div class="mb-6 flex gap-2 flex-wrap">
    <a href="{{ route('members.index') }}" class="px-4 py-2 rounded-lg bg-orange-600 text-white hover:bg-orange-700 transition font-semibold">
        Semua
    </a>
    @foreach(['PG', 'SG', 'SF', 'PF', 'C'] as $pos)
    <a href="{{ route('members.index', ['position' => $pos]) }}" class="px-4 py-2 rounded-lg bg-gray-300 text-gray-800 hover:bg-gray-400 transition font-semibold">
        {{ $pos }}
    </a>
    @endforeach
</div>

<!-- Members Grid -->
<div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($members as $member)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-32 flex items-center justify-center">
            <div class="text-6xl font-bold text-white">
                #{{ str_pad($member->jersey_number, 2, '0', STR_PAD_LEFT) }}
            </div>
        </div>
        <div class="p-4">
            <h3 class="text-xl font-bold text-gray-800">{{ $member->player_name }}</h3>
            <div class="mt-3 space-y-2">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Posisi</span>
                    <span class="font-semibold text-orange-600">{{ $member->position }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 text-sm">Bergabung</span>
                    <span class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($member->joined_date)->format('d M Y') }}</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t">
                <p class="text-xs text-gray-500">
                    Nomor Punggung: {{ $member->jersey_number }}
                </p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <p class="text-center text-gray-500 py-12">Belum ada pemain terdaftar</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $members->links() }}
</div>
@endsection
