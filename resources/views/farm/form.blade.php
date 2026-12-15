@extends('layouts.app')

@php
    $editing = $item !== null;
    $value = fn (string $key, mixed $fallback = '') => old($key, $item?->$key ?? $fallback);
@endphp

@section('title', ($editing ? 'Ubah ' : 'Tambah ').$title)
@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">RUANG KERJA / {{ strtoupper($title) }}</span><h1>{{ $editing ? 'Ubah' : 'Tambah' }} {{ $title }}</h1><p class="muted">Isi informasi berikut dengan data pertanian yang sesuai.</p></div>
        <a class="button button-outline" href="{{ route('farm.index', $resource) }}">← Kembali</a>
    </div>
    <section class="panel form-panel">
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ $editing ? route('farm.update', [$resource, $item->id]) : route('farm.store', $resource) }}" class="record-form">
            @csrf
            @if($editing)@method('PUT')@endif
            @if($resource === 'lands')
                <div class="form-grid">
                    <label>Nama lahan<input name="name" value="{{ $value('name') }}" placeholder="Contoh: Blok Utara" required maxlength="120">@error('name')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Lokasi<input name="location" value="{{ $value('location') }}" placeholder="Desa, kecamatan" required maxlength="180">@error('location')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Luas (hektare)<input type="number" step="0.01" min="0.01" name="area_hectares" value="{{ $value('area_hectares') }}" placeholder="1.50" required>@error('area_hectares')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Jenis tanah<input name="soil_type" value="{{ $value('soil_type') }}" placeholder="Contoh: Lempung berpasir" required maxlength="80">@error('soil_type')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Status lahan<select name="status" required>@foreach(['available' => 'Tersedia', 'planted' => 'Ditanami', 'resting' => 'Istirahat'] as $key => $label)<option value="{{ $key }}" @selected($value('status', 'available') === $key)>{{ $label }}</option>@endforeach</select></label>
                </div>
            @elseif($resource === 'crops')
                <div class="form-grid">
                    <label>Nama tanaman<input name="name" value="{{ $value('name') }}" placeholder="Contoh: Padi" required maxlength="120">@error('name')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Kategori<select name="category" required>@foreach(['Pangan', 'Hortikultura'] as $category)<option value="{{ $category }}" @selected($value('category', 'Pangan') === $category)>{{ $category }}</option>@endforeach</select></label>
                    <label>Varietas<input name="variety" value="{{ $value('variety') }}" placeholder="Contoh: Inpari 32" maxlength="120"></label>
                    <label>Siklus tanam (hari)<input type="number" min="1" max="1000" name="planting_cycle_days" value="{{ $value('planting_cycle_days') }}" placeholder="110" required>@error('planting_cycle_days')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Target hasil (kg/ha)<input type="number" step="0.01" min="0.01" name="target_yield_kg_per_hectare" value="{{ $value('target_yield_kg_per_hectare') }}" placeholder="6000" required>@error('target_yield_kg_per_hectare')<small class="field-error">{{ $message }}</small>@enderror</label>
                </div>
                <div class="form-hint">Target hasil digunakan untuk membuat estimasi panen di dashboard.</div>
            @elseif($resource === 'schedules')
                <div class="form-grid">
                    <label>Lahan<select name="land_id" required><option value="">Pilih lahan</option>@foreach($options['lands'] as $land)<option value="{{ $land->id }}" @selected((string)$value('land_id', $item?->land_id) === (string)$land->id)>{{ $land->name }} · {{ $land->location }} ({{ $land->area_hectares }} ha)</option>@endforeach</select>@error('land_id')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Tanaman<select name="crop_id" required><option value="">Pilih tanaman</option>@foreach($options['crops'] as $crop)<option value="{{ $crop->id }}" @selected((string)$value('crop_id', $item?->crop_id) === (string)$crop->id)>{{ $crop->name }} · {{ $crop->category }}</option>@endforeach</select>@error('crop_id')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Tanggal tanam<input type="date" name="planted_at" value="{{ $value('planted_at', $item?->planted_at?->format('Y-m-d')) }}" required>@error('planted_at')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Perkiraan tanggal panen<input type="date" name="expected_harvest_at" value="{{ $value('expected_harvest_at', $item?->expected_harvest_at?->format('Y-m-d')) }}" required>@error('expected_harvest_at')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Rencana pemupukan<input name="fertilizer_plan" value="{{ $value('fertilizer_plan') }}" placeholder="Contoh: Kompos saat olah tanah" maxlength="180"></label>
                    <label>Status<select name="status" required>@foreach(['planned' => 'Direncanakan', 'growing' => 'Berjalan', 'harvested' => 'Dipanen', 'cancelled' => 'Dibatalkan'] as $key => $label)<option value="{{ $key }}" @selected($value('status', 'planned') === $key)>{{ $label }}</option>@endforeach</select></label>
                    <label class="span-two">Catatan<textarea name="notes" rows="4" placeholder="Catatan kondisi lahan, irigasi, atau pemeliharaan">{{ $value('notes') }}</textarea></label>
                </div>
                <div class="form-hint">Satu lahan hanya dapat memiliki satu jadwal berstatus direncanakan atau berjalan pada satu waktu.</div>
            @else
                <div class="form-grid">
                    <label>Jadwal tanam<select name="planting_schedule_id" required><option value="">Pilih jadwal aktif</option>@foreach($options['schedules'] as $schedule)<option value="{{ $schedule->id }}" @selected((string)$value('planting_schedule_id', $item?->planting_schedule_id) === (string)$schedule->id)>{{ $schedule->crop->name }} · {{ $schedule->land->name }} · panen {{ $schedule->expected_harvest_at->format('d/m/Y') }}</option>@endforeach</select>@error('planting_schedule_id')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Tanggal panen<input type="date" name="harvested_at" value="{{ $value('harvested_at', $item?->harvested_at?->format('Y-m-d')) }}" required>@error('harvested_at')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Jumlah panen (kg)<input type="number" step="0.01" min="0.01" name="quantity_kg" value="{{ $value('quantity_kg') }}" placeholder="4500" required>@error('quantity_kg')<small class="field-error">{{ $message }}</small>@enderror</label>
                    <label>Kualitas hasil<select name="quality" required>@foreach(['Premium', 'Baik', 'Perlu sortir'] as $quality)<option value="{{ $quality }}" @selected($value('quality', 'Baik') === $quality)>{{ $quality }}</option>@endforeach</select></label>
                    <label>Harga jual (Rp/kg)<input type="number" step="0.01" min="0" name="selling_price_per_kg" value="{{ $value('selling_price_per_kg') }}" placeholder="6500"></label>
                    <label class="span-two">Catatan<textarea name="notes" rows="4" placeholder="Catatan kualitas, penyimpanan, atau distribusi">{{ $value('notes') }}</textarea></label>
                </div>
            @endif
            <div class="form-actions"><a class="button button-outline" href="{{ route('farm.index', $resource) }}">Batal</a><button class="button button-primary" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan data' }} <span>→</span></button></div>
        </form>
    </section>
@endsection
