<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Produk</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            :root { --bs-primary: #0d6efd; }
        </style>
    </head>
    <body>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">Edit Produk</div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                         @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('products.update', $products->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="txtnama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="txtnama" name="txtnama" value="{{ old('txtnama', $products->title) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="txtdeskripsi" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="txtdeskripsi" name="txtdeskripsi" rows="4" required>{{ old('txtdeskripsi', $products->description) }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="txtstok" class="form-label">Stok</label>
                                        <input type="number" class="form-control" id="txtstok" name="txtstok" value="{{ old('txtstok', $products->stock) }}" min="0" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="txtharga" class="form-label">Harga</label>
                                        <input type="number" class="form-control" id="txtharga" name="txtharga" value="{{ old('txtharga', $products->price) }}" min="0" step="0.01" required>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('products.index') }}" class="btn btn-danger">Batal</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>