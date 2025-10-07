<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Kantin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #fafafa;
      font-family: "Poppins", sans-serif;
    }
    h2 {
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .category-title {
      border-left: 5px solid #0d6efd;
      padding-left: 10px;
      font-weight: 600;
      color: #333;
    }
    .product-card {
      border: 1px solid #eee;
      border-radius: 10px;
      transition: all 0.2s ease-in-out;
      background-color: white;
    }
    .product-card:hover {
      transform: translateY(-3px);
      border-color: #0d6efd;
    }
    .product-card img {
      border-radius: 10px 10px 0 0;
      height: 160px;
      object-fit: cover;
    }
    .btn-action {
      border-radius: 8px;
      font-size: 0.85rem;
    }
    .modal-header h5 {
      font-weight: 600;
    }
  </style>
</head>
<body>
<div class="container py-4">

  @if(session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('status') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Katalog Produk Kantin</h2>
    <button class="btn btn-primary px-3 py-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
      <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </button>
  </div>

  @php
    $kategoriList = [
      'makanan' => '🍱 Makanan',
      'minuman' => '🥤 Minuman',
      'snack'   => '🍪 Snack',
      'lainnya' => '🛒 Lainnya'
    ];
  @endphp

  @foreach ($kategoriList as $key => $label)
    <div class="mb-5">
      <h4 class="category-title mb-3">{{ $label }}</h4>
      <div class="d-flex flex-wrap gap-3">
        @forelse ($products->where('kategori', $key) as $product)
          <div class="product-card" style="width: 220px;">
            @if($product->gambar)
              <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_product }}">
            @else
              <img src="https://via.placeholder.com/200" alt="No Image">
            @endif
            <div class="p-3">
              <h6 class="mb-1">{{ $product->nama_product }}</h6>
              <small class="text-muted d-block mb-1">Stok: {{ $product->stok }}</small>
              <p class="text-success fw-semibold mb-2">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-warning btn-action"
                        data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger btn-action"
                        data-bs-toggle="modal" data-bs-target="#deleteProductModal{{ $product->id }}">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
              <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-content">
                  <div class="modal-header bg-warning-subtle">
                    <h5>Edit Produk</h5>
                  </div>
                  <div class="modal-body">
                    <input type="text" name="nama_product" value="{{ $product->nama_product }}" class="form-control mb-2" required>
                    <select name="kategori" class="form-select mb-2">
                      @foreach(['makanan','minuman','snack','lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ $product->kategori == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                      @endforeach
                    </select>
                    <textarea name="deskripsi" class="form-control mb-2">{{ $product->deskripsi }}</textarea>
                    <input type="number" name="stok" value="{{ $product->stok }}" class="form-control mb-2">
                    <input type="number" step="0.01" name="harga" value="{{ $product->harga }}" class="form-control mb-2">
                    <input type="file" name="gambar" class="form-control">
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="modal fade" id="deleteProductModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
              <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                  <div class="modal-header bg-danger text-white"><h5>Hapus Produk</h5></div>
                  <div class="modal-body">
                    Yakin ingin menghapus <strong>{{ $product->nama_product }}</strong>?
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

        @empty
          <p class="text-muted">Belum ada produk di kategori ini.</p>
        @endforelse
      </div>
    </div>
  @endforeach

</div>

<div class="modal fade" id="addProductModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <div class="modal-header bg-primary-subtle">
          <h5>Tambah Produk</h5>
        </div>
        <div class="modal-body">
          <input type="text" name="nama_product" class="form-control mb-2" placeholder="Nama Produk" required>
          <select name="kategori" class="form-select mb-2" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="makanan">Makanan</option>
            <option value="minuman">Minuman</option>
            <option value="snack">Snack</option>
            <option value="lainnya">Lainnya</option>
          </select>
          <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>
          <input type="number" name="stok" class="form-control mb-2" placeholder="Stok" required>
          <input type="number" step="0.01" name="harga" class="form-control mb-2" placeholder="Harga" required>
          <input type="file" name="gambar" class="form-control">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
