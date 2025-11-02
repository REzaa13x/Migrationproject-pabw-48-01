@extends('admin.layouts.master')

@section('title', 'Edit Kampanye: ' . $campaign->title)

@section('content')
<div class="card shadow mb-4" style="border-left: 5px solid #007BFF;">
    <div class="card-header py-3" style="background-color: #003366;">
        <h6 class="m-0 font-weight-bold text-white">Edit Kampanye Donasi</h6>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.campaigns.update', $campaign->id) }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="mb-3">
                <label class="form-label" style="color: #003366;">Judul Kampanye</label>
                <input 
                    type="text" 
                    name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $campaign->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Target --}}
            <div class="mb-3">
                <label class="form-label" style="color: #003366;">Target Donasi (Rp)</label>
                <input 
                    type="number" 
                    name="target_amount"
                    class="form-control @error('target_amount') is-invalid @enderror"
                    value="{{ old('target_amount', $campaign->target_amount) }}" 
                    required min="1000">
                @error('target_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label class="form-label" style="color: #003366;">Deskripsi</label>
                <textarea 
                    name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="5" required>{{ old('description', $campaign->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Tanggal Berakhir --}}
            <div class="mb-4">
                <label class="form-label" style="color: #003366;">Batas Akhir (Opsional)</label>
                <input 
                    type="date" 
                    name="end_date"
                    class="form-control @error('end_date') is-invalid @enderror"
                    value="{{ old('end_date', $campaign->end_date ? \Carbon\Carbon::parse($campaign->end_date)->format('Y-m-d') : '') }}">
                @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Upload Gambar (opsional) --}}
            <div class="mb-4">
                <label class="form-label" style="color: #003366;">Gambar Kampanye (Opsional)</label>
                <input type="file" name="image" class="form-control">

                @if (!empty($campaign->image))
                    <div class="mt-2">
                        <small>Gambar Saat Ini:</small><br>
                        <img src="{{ asset('storage/campaigns/' . $campaign->image) }}" 
                             width="120" height="120"
                             style="object-fit: cover; border-radius: 8px;">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-edit"></i> Perbarui Kampanye
            </button>
            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">Batal</a>

        </form>

    </div>
</div>
@endsection
