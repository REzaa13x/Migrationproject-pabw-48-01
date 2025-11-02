@extends('admin.layouts.master')

@section('title', 'Daftar Kampanye Donasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: #003366;">Daftar Kampanye</h2>

    <a href="{{ route('admin.campaigns.create') }}" 
       class="btn btn-primary" 
       style="background-color: #007BFF; border-color: #007BFF;">
        + Tambah Kampanye Baru
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr style="background-color: #003366; color: white;">
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Target</th>
                        <th>Terkumpul</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($campaigns as $campaign)
                    <tr>
                        <td>
                            @if(!empty($campaign->image))
                                <img src="{{ asset('storage/campaigns/' . $campaign->image) }}" 
                                     width="70" height="70" style="object-fit: cover; border-radius: 8px;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td style="color: #003366; font-weight: bold;">
                            {{ $campaign->title }}
                        </td>

                        <td>Rp{{ number_format($campaign->target_amount, 0, ',', '.') }}</td>

                        <td>Rp{{ number_format($campaign->current_amount, 0, ',', '.') }}</td>

                        <td>
                            <span class="badge {{ $campaign->status == 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $campaign->status }}
                            </span>
                        </td>

                        <td>{{ $campaign->created_at->format('d/m/Y') }}</td>

                        <td>
                            <a href="{{ route('admin.campaigns.edit', $campaign->id) }}" 
                               class="btn btn-sm btn-warning">Edit</a>
                            
                            <form action="{{ route('admin.campaigns.destroy', $campaign->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kampanye ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center p-4">
                            Belum ada kampanye. Silahkan buat yang baru!
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
