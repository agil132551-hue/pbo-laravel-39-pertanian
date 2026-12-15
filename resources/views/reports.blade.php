@extends('layouts.app')

@section('title', 'Laporan')
@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">ANALISIS MUSIM</span><h1>Laporan hasil panen</h1><p class="muted">Rekapitulasi produksi dan nilai hasil berdasarkan catatan panen.</p></div>
        <a class="button button-outline" href="{{ route('farm.index', 'harvests') }}">Kelola hasil panen <span>→</span></a>
    </div>
    <div class="report-summary-grid">
        <article class="report-summary"><span class="stat-label">TOTAL PRODUKSI</span><strong>{{ number_format($totalKg, 0, ',', '.') }} <i>kg</i></strong><small>akumulasi seluruh catatan panen</small></article>
        <article class="report-summary"><span class="stat-label">ESTIMASI NILAI JUAL</span><strong>Rp {{ number_format($totalValue, 0, ',', '.') }}</strong><small>dari jumlah × harga jual yang dicatat</small></article>
        <article class="report-summary"><span class="stat-label">CATATAN PANEN</span><strong>{{ $harvests->count() }} <i>terbaru</i></strong><small>daftar di bawah menampilkan hingga 50 data</small></article>
    </div>
    <div class="report-columns">
        <section class="panel">
            <div class="panel-heading"><div><span class="eyebrow">PER BULAN</span><h2>Produksi terbaru</h2></div></div>
            @forelse($monthly as $month => $items)
                @php $monthTotal = $items->sum('quantity_kg'); @endphp
                <div class="month-row"><div><strong>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</strong><small>{{ $items->count() }} catatan panen</small></div><strong>{{ number_format($monthTotal, 0, ',', '.') }} kg</strong><div class="bar-track"><span style="width: {{ $totalKg > 0 ? min(100, max(4, $monthTotal / $totalKg * 100)) : 0 }}%"></span></div></div>
            @empty<div class="empty-state"><strong>Belum ada hasil panen.</strong><span>Catat panen untuk melihat laporan per periode.</span></div>@endforelse
        </section>
        <section class="panel">
            <div class="panel-heading"><div><span class="eyebrow">CATATAN TERBARU</span><h2>Rincian panen</h2></div></div>
            <div class="report-table-wrap"><table class="compact-table"><thead><tr><th>Tanggal</th><th>Komoditas / Lahan</th><th>Hasil</th></tr></thead><tbody>
                @forelse($harvests as $harvest)<tr><td>{{ $harvest->harvested_at->format('d M Y') }}</td><td><strong>{{ $harvest->plantingSchedule->crop->name }}</strong><small>{{ $harvest->plantingSchedule->land->name }}</small></td><td>{{ number_format((float)$harvest->quantity_kg, 0, ',', '.') }} kg</td></tr>
                @empty<tr><td colspan="3" class="table-empty">Belum ada data.</td></tr>@endforelse
            </tbody></table></div>
        </section>
    </div>
@endsection
