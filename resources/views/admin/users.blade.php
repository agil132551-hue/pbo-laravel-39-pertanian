@extends('layouts.app')

@section('title', 'Pengguna')
@section('content')
    <div class="page-heading"><div><span class="eyebrow">PANEL ADMIN</span><h1>Pengguna terdaftar</h1><p class="muted">Pantau akun dan jumlah catatan yang dikelola di platform.</p></div></div>
    <section class="panel table-panel">
        <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Lahan</th><th>Tanaman</th><th>Jadwal</th><th>Panen</th></tr></thead><tbody>
            @foreach($users as $user)<tr><td><strong>{{ $user->name }}</strong></td><td>{{ $user->email }}</td><td><span class="role-pill">{{ strtoupper($user->role) }}</span></td><td>{{ $user->lands_count }}</td><td>{{ $user->crops_count }}</td><td>{{ $user->planting_schedules_count }}</td><td>{{ $user->harvests_count }}</td></tr>@endforeach
        </tbody></table></div>
        <div class="table-bottom"><span>{{ $users->total() }} pengguna</span>{{ $users->links() }}</div>
    </section>
@endsection
