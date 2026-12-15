@extends('layouts.app')

@section('title', 'Ringkasan')
@section('content')
    <div class="welcome-row">
        <div><span class="eyebrow">RINGKASAN MUSIM</span><h1>Selamat datang, {{ auth()->user()->name }}<span class="heading-period">.</span></h1><p class="muted">Pantau lahan dan perjalanan musim tanammu dari sini.</p></div>
        <a class="button button-primary" href="{{ route('farm.create', 'schedules') }}">+ Jadwalkan tanam</a>
    </div>
    <div class="stat-grid">
        <article class="stat-card"><span class="stat-icon olive">L</span><span class="stat-label">TOTAL LAHAN</span><strong>{{ $stats['land_count'] }}</strong><small>bidang terdaftar</small></article>
        <article class="stat-card"><span class="stat-icon blue">A</span><span class="stat-label">LUAS KELOLA</span><strong>{{ number_format($stats['total_area'], 2, ',', '.') }} <i>ha</i></strong><small>hektare tercatat</small></article>
        <article class="stat-card"><span class="stat-icon amber">J</span><span class="stat-label">SIKLUS AKTIF</span><strong>{{ $stats['active_schedules'] }}</strong><small>jadwal tanam berjalan</small></article>
        <article class="stat-card"><span class="stat-icon green">P</span><span class="stat-label">TOTAL PANEN</span><strong>{{ number_format($stats['harvest_total'], 0, ',', '.') }} <i>kg</i></strong><small>hasil tercatat</small></article>
    </div>
    <div class="dashboard-grid">
        <section class="panel schedule-panel">
            <div class="panel-heading"><div><span class="eyebrow">LINIMASA</span><h2>Jadwal panen mendatang</h2></div><a class="text-link" href="{{ route('farm.index', 'schedules') }}">Semua jadwal <span>→</span></a></div>
            @forelse($upcoming as $schedule)
                <div class="timeline-item"><div class="timeline-date"><strong>{{ $schedule->expected_harvest_at->format('d') }}</strong><small>{{ $schedule->expected_harvest_at->translatedFormat('M') }}</small></div><div class="timeline-detail"><strong>{{ $schedule->crop->name }} <span class="status status-{{ $schedule->status }}">{{ $schedule->status === 'planned' ? 'Direncanakan' : 'Berjalan' }}</span></strong><small>{{ $schedule->land->name }} · {{ $schedule->land->location }}</small></div><span class="timeline-arrow">↗</span></div>
            @empty
                <div class="empty-state"><strong>Belum ada jadwal aktif.</strong><span>Tambahkan jadwal tanam untuk mulai menghitung estimasi panen.</span></div>
            @endforelse
            @if($upcoming->isNotEmpty())
                <div class="estimate-strip"><span>ESTIMASI HASIL SIKLUS</span><div>@foreach($estimates->take(3) as $estimate)<span>{{ $estimate['crop'] }} <strong>{{ number_format($estimate['quantity'], 0, ',', '.') }} kg</strong></span>@endforeach</div></div>
            @endif
        </section>
        <section class="panel report-panel">
            <div class="panel-heading"><div><span class="eyebrow">REKAP PRODUKSI</span><h2>Ringkasan panen</h2></div><span class="report-mark">01</span></div>
            <div class="report-number">{{ number_format($report['quantity_kg'], 0, ',', '.') }} <span>kg</span></div>
            <p class="muted">Total hasil panen yang tercatat</p>
            <div class="report-divider"></div>
            <div class="report-row"><span>Luas lahan terkelola</span><strong>{{ number_format($report['area_hectares'], 2, ',', '.') }} ha</strong></div>
            <div class="report-row"><span>Rerata hasil per hektare</span><strong>{{ number_format($report['yield_per_hectare'], 0, ',', '.') }} kg/ha</strong></div>
            <a class="button button-outline button-wide" href="{{ route('reports') }}">Lihat ringkasan laporan <span>→</span></a>
        </section>
    </div>
    <section class="inspiration-band"><div><span class="eyebrow">PERTANIAN LEBIH TERENCANA</span><h2>Dari pengelolaan lahan hingga pencatatan hasil.</h2><p>Rencanakan siklus budidaya, catat pemupukan, dan pantau hasil panen dalam satu alur.</p></div><a href="https://www.total-erp.com/software-agrikultur/" target="_blank" rel="noopener noreferrer">Inspirasi agrikultur <span>↗</span></a></section>
@endsection
