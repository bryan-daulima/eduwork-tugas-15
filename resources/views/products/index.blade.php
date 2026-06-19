<x-layout title="Produk - Eduwork Ecommerce" heading="Daftar Produk">
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="toolbar">
        <h2 style="margin:0;">Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    @if ($products->isEmpty())
        <div class="empty">Belum ada produk. Klik <strong>Tambah Produk</strong> untuk menambahkan data.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $products->firstItem() + $loop->index }}</td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <div class="actions" style="margin-top:0;">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-light">Lihat</a>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-light">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper" style="margin-top:1rem;">
            {{ $products->links() }}
        </div>
    @endif
</x-layout>
