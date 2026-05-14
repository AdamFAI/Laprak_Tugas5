@extends('template')
@section('title', $product->name)
@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">{{ $product->name }}</h3>
                    <p class="card-text">
                        <strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}<br>
                        <strong>Dibuat pada:</strong> {{ $product->created_at->format('d M Y H:i') }}<br>
                        <strong>Terakhir diupdate:</strong> {{ $product->updated_at->format('d M Y H:i') }}
                    </p>

                    @if($product->variants()->count() > 0)
                    <div class="mt-4">
                        <h5>Variant Tersedia:</h5>
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Prosesor</th>
                                    <th>RAM</th>
                                    <th>Storage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->variants as $variant)
                                <tr>
                                    <td>{{ $variant->name }}</td>
                                    <td>{{ $variant->processor }}</td>
                                    <td>{{ $variant->memory }}</td>
                                    <td>{{ $variant->storage }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('variants.index', $product->id) }}" class="btn btn-info">Kelola Variant</a>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
