@extends('layouts.app')

@php
    $headings = match ($resource) {
        'lands' => ['Nama lahan', 'Lokasi', 'Luas', 'Jenis tanah', 'Status'],
        'crops' => ['Nama tanaman', 'Kategori', 'Varietas', 'Siklus', 'Potensi hasil'],
        'schedules' => ['Tanaman', 'Lahan', 'Tanggal tanam', 'Perkiraan panen', 'Status'],
        'harvests' => ['Tanaman', 'Lahan', 'Tanggal panen', 'Jumlah', 'Kualitas'],
    };
@endphp

@section('title', $title)
@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">DATA PERTANIAN</span><h1>{{ $title }}</h1><p class="muted">Kelola dan telusuri data {{ strtolower($title) }} yang tercatat.</p></div>
        <a class="button button-primary" href="{{ route('farm.create', $resource) }}">+ Tambah {{ $title }}</a>
    </div>
    <section class="panel table-panel">
        <form class="filter-bar" method="GET" action="{{ route('farm.index', $resource) }}">
            <label class="search-control"><span>⌕</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($title) }}..."></label>
            @if(in_array($resource, ['lands', 'schedules'], true))
                <select name="status" aria-label="Filter status">
                    <option value="">Semua status</option>
                    @foreach($resource === 'lands' ? ['available' => 'Tersedia', 'planted' => 'Ditanami', 'resting' => 'Istirahat'] : ['planned' => 'Direncanakan', 'growing' => 'Berjalan', 'harvested' => 'Dipanen', 'cancelled' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @endif
            @if($resource === 'harvests')
                <select name="quality" aria-label="Filter kualitas">
                    <option value="">Semua kualitas</option>
                    @foreach(['Premium', 'Baik', 'Perlu sortir'] as $quality)<option value="{{ $quality }}" @selected(request('quality') === $quality)>{{ $quality }}</option>@endforeach
                </select>
            @endif
            <button class="button button-soft" type="submit">Terapkan</button>
            @if(request()->hasAny(['q', 'status', 'quality']))<a class="clear-link" href="{{ route('farm.index', $resource) }}">Reset</a>@endif
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr>@foreach($headings as $heading)<th>{{ $heading }}</th>@endforeach<th class="actions-heading">Aksi</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            @foreach($cells[$loop->index] as $cell)
                                <td>
                                    @if($loop->last && in_array($resource, ['lands', 'schedules'], true))
                                        <span class="status status-{{ $cell }}">{{ match($cell) { 'available' => 'Tersedia', 'planted' => 'Ditanami', 'resting' => 'Istirahat', 'planned' => 'Direncanakan', 'growing' => 'Berjalan', 'harvested' => 'Dipanen', 'cancelled' => 'Dibatalkan', default => $cell } }}</span>
                                    @elseif($loop->last && $resource === 'harvests')
                                        <span class="status status-{{ $cell === 'Premium' ? 'premium' : ($cell === 'Baik' ? 'good' : 'resting') }}">{{ $cell }}</span>
                                    @else{{ $cell }}@endif
                                </td>
                            @endforeach
                            <td><div class="row-actions"><a href="{{ route('farm.edit', [$resource, $row->id]) }}">Ubah</a><form method="POST" action="{{ route('farm.destroy', [$resource, $row->id]) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td class="table-empty" colspan="{{ count($headings) + 1 }}"><strong>Belum ada data {{ strtolower($title) }}.</strong><span>Gunakan tombol “Tambah” untuk membuat catatan pertama.</span></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-bottom"><span>Menampilkan {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} dari {{ $rows->total() }} data</span>{{ $rows->links() }}</div>
    </section>
    @if($resource === 'crops')
        <p class="table-footnote">Potensi hasil per hektare adalah target acuan. Estimasi pada dashboard menyesuaikan luas lahan dan kategori tanaman.</p>
    @endif
@endsection
