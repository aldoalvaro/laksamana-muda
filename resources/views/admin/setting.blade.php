@extends('admin.layout.app')

@section('konten')
<div class="container mt-4">

    <h3>Pengaturan Logo</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm p-4">
        <form action="{{ route('settings.logo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Upload Logo Baru</label>
                <input type="file" class="form-control" name="logo">
                @error('logo')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            @if(!empty($logo?->setting_value))
                <div class="mb-3">
                    <label class="form-label">Logo Saat Ini:</label> <br>
                    <img src="{{ asset($logo->setting_value) }}"
                         alt="Logo"
                         class="img-thumbnail"
                         style="max-height: 120px;">
                </div>
            @endif

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
        </form>
    </div>

</div>
@endsection
