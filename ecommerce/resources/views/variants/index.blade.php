@extends('template')
@section('title', 'Daftar Variant - ' . $product->name)
@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-10">
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3>Variant dari: {{ $product->name }}</h3>
                    <p class="text-muted">Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <a href="{{ route('variants.create', $product->id) }}" class="btn btn-success">Tambah Variant</a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>

            @if($variants->count() > 0)
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Prosesor</th>
                        <th>RAM</th>
                        <th>Storage</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($variants as $variant)
                    <tr>
                        <td>{{ $variant->name }}</td>
                        <td>{{ Str::limit($variant->description, 50) }}</td>
                        <td>{{ $variant->processor }}</td>
                        <td>{{ $variant->memory }}</td>
                        <td>{{ $variant->storage }}</td>
                        <td>
                            <a href="{{ route('variants.edit', [$product->id, $variant->id]) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form method="POST" action="{{ route('variants.destroy', [$product->id, $variant->id]) }}" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="alert alert-info">Belum ada variant untuk produk ini. <a href="{{ route('variants.create', $product->id) }}">Buat sekarang</a></div>
            @endif
        </div>
    </div>
</div>
@endsection
