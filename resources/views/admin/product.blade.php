@section('title', 'Kelola Produk')
<x-admin.layout>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Produk</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Produk
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <table id="example" class="display w-100">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Ukuran</th>
                <th>Varian</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>
                        @if ($product->foto)
                            <img src="{{ asset('storage/' . $product->foto) }}"
                                 alt="{{ $product->nama_barang }}"
                                 style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>{{ $product->nama_barang }}</td>
                    <td>{{ $product->ukuran }}</td>
                    <td>{{ $product->varian }}</td>
                    <td>Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td>{{ $product->stok ?? 0 }}</td>
                    <td>
                        @if ($product->deleted_at)
                            <span class="badge bg-danger">Dihapus</span>
                        @elseif ($product->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <button type="button"
                                class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit"
                                data-id="{{ $product->id }}"
                                data-nama="{{ $product->nama_barang }}"
                                data-ukuran="{{ $product->ukuran }}"
                                data-varian="{{ $product->varian }}"
                                data-harga="{{ $product->harga }}"
                                data-stok="{{ $product->stok }}"
                                data-deskripsi="{{ $product->deskripsi }}"
                                data-is_active="{{ $product->is_active ? '1' : '0' }}">
                            Edit
                        </button>

                        @if (!$product->deleted_at)
                            <button type="button"
                                    class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapus"
                                    data-id="{{ $product->id }}"
                                    data-nama="{{ $product->nama_barang }}">
                                Hapus
                            </button>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Ukuran</th>
                <th>Varian</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
    </table>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="nama_barang" class="form-control" required maxlength="150">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Ukuran <span class="text-danger">*</span></label>
                                <input type="text" name="ukuran" class="form-control" required maxlength="50">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Varian <span class="text-danger">*</span></label>
                                <input type="text" name="varian" class="form-control" required maxlength="50">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Harga <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" class="form-control" required min="0" step="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="is_active" class="form-select">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Foto Produk</label>
                                <input type="file" name="foto" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp">
                                <div class="form-text">Max 2MB. Format: jpg, jpeg, png, webp.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="nama_barang" id="edit_nama_barang" class="form-control" required maxlength="150">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Ukuran <span class="text-danger">*</span></label>
                                <input type="text" name="ukuran" id="edit_ukuran" class="form-control" required maxlength="50">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Varian <span class="text-danger">*</span></label>
                                <input type="text" name="varian" id="edit_varian" class="form-control" required maxlength="50">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Harga <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" id="edit_harga" class="form-control" required min="0" step="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" id="edit_stok" class="form-control" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="is_active" id="edit_is_active" class="form-select">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ganti Foto Produk</label>
                                <input type="file" name="foto" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp">
                                <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus produk <strong id="hapus_nama"></strong>?
                    <p class="text-muted small mt-2">Produk akan dihapus dan tidak tampil di toko.</p>
                </div>
                <form id="formHapus" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModal = document.getElementById('modalEdit');
        if (editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                const id = btn.getAttribute('data-id');
                const form = document.getElementById('formEdit');
                form.action = `/admin/product/${id}`;
                document.getElementById('edit_nama_barang').value = btn.getAttribute('data-nama') || '';
                document.getElementById('edit_ukuran').value = btn.getAttribute('data-ukuran') || '';
                document.getElementById('edit_varian').value = btn.getAttribute('data-varian') || '';
                document.getElementById('edit_harga').value = btn.getAttribute('data-harga') || '';
                document.getElementById('edit_stok').value = btn.getAttribute('data-stok') || 0;
                document.getElementById('edit_deskripsi').value = btn.getAttribute('data-deskripsi') || '';
                document.getElementById('edit_is_active').value = btn.getAttribute('data-is_active') || '1';
            });
        }

        const deleteModal = document.getElementById('modalHapus');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                const id = btn.getAttribute('data-id');
                const nama = btn.getAttribute('data-nama');
                const form = document.getElementById('formHapus');
                form.action = `/admin/product/${id}`;
                document.getElementById('hapus_nama').textContent = nama || 'produk ini';
            });
        }
    });
</script>

</x-admin.layout>