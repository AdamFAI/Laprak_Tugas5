@extends('template')
@section('title', 'Form {{ $title }} Variant')
@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <h4>Form {{ $title }} Variant</h4>
            <p class="text-muted">Produk: <strong>{{ $product->name }}</strong></p>
            
            <form class="border p-4" method="POST" action="{{ $route }}">
                @csrf
                @if($method === 'PUT')
                @method('PUT')
                @endif
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Variant</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $variant->name) }}" placeholder="Contoh: Variant A">
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Deskripsi lengkap produk">{{ old('description', $variant->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="processor" class="form-label">Prosesor</label>
                    <input type="text" name="processor" id="processor" class="form-control @error('processor') is-invalid @enderror" value="{{ old('processor', $variant->processor) }}" placeholder="Contoh: Intel Core i7">
                    @error('processor')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="memory" class="form-label">RAM</label>
                    <input type="text" name="memory" id="memory" class="form-control @error('memory') is-invalid @enderror" value="{{ old('memory', $variant->memory) }}" placeholder="Contoh: 16GB">
                    @error('memory')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="storage" class="form-label">Storage</label>
                    <input type="text" name="storage" id="storage" class="form-control @error('storage') is-invalid @enderror" value="{{ old('storage', $variant->storage) }}" placeholder="Contoh: 512GB SSD">
                    @error('storage')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('variants.index', $product->id) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
