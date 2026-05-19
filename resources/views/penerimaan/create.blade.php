@extends('layout')
@section('title', 'Tambah Penerimaan Barang')

@section('content')
<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-file-text"></i> Informasi Penerimaan</h6>
                <form action="{{ route('penerimaan.store') }}" method="POST" id="formPenerimaan">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">No. Nota <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_nota" class="form-control" required placeholder="cth: NOT-001" value="{{ old('nomor_nota') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Supplier</label>
                        <input type="text" name="supplier" class="form-control" placeholder="Nama supplier" value="{{ old('supplier') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Opsional" value="{{ old('keterangan') }}">
                    </div>
                </div>

                <hr class="my-3">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Barang</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahBaris()">
                        <i class="bi bi-plus"></i> Tambah Baris
                    </button>
                </div>

                <table class="table table-bordered" id="tabelBarang">
                    <thead class="table-light">
                        <tr>
                            <th>Barang</th>
                            <th style="width:100px">Jumlah</th>
                            <th style="width:140px">Harga Satuan</th>
                            <th style="width:40px"></th>
                        </tr>
                    </thead>
                    <tbody id="bodyBarang">
                        <tr>
                            <td>
                                <select name="barang_id[]" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_barang }} ({{ $b->kode_barcode }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="qty[]" class="form-control" min="1" value="1" required></td>
                            <td><input type="number" name="harga_satuan[]" class="form-control" placeholder="Opsional"></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)"><i class="bi bi-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-end gap-2 mt-2">
                    <a href="{{ route('penerimaan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Penerimaan</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6><i class="bi bi-upc-scan"></i> Scanner Barcode</h6>
                <p class="text-muted" style="font-size:13px">Scan barcode → barang otomatis ditambahkan ke daftar</p>
                <input type="text" id="scanInput" class="form-control font-monospace mb-2" placeholder="Scan di sini..." autofocus>
                <div id="hasilScan"></div>
                <hr>
                <small class="text-muted"><i class="bi bi-info-circle"></i> Klik kotak scan lalu tembakkan scanner ke barcode produk</small>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const barangData = @json($barang);

function getBarangOptions(selectedId = '') {
    let opts = '<option value="">-- Pilih Barang --</option>';
    barangData.forEach(b => {
        opts += `<option value="${b.id}" ${b.id == selectedId ? 'selected' : ''}>${b.nama_barang} (${b.kode_barcode})</option>`;
    });
    return opts;
}

function tambahBaris(barangId = '', qty = 1) {
    const tbody = document.getElementById('bodyBarang');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><select name="barang_id[]" class="form-select" required>${getBarangOptions(barangId)}</select></td>
        <td><input type="number" name="qty[]" class="form-control" min="1" value="${qty}" required></td>
        <td><input type="number" name="harga_satuan[]" class="form-control" placeholder="Opsional"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)"><i class="bi bi-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function hapusBaris(btn) {
    const rows = document.querySelectorAll('#bodyBarang tr');
    if (rows.length > 1) btn.closest('tr').remove();
}

// Scan barcode → otomatis tambah ke daftar barang
document.getElementById('scanInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && this.value.trim() !== '') {
        const kode = this.value.trim();
        const barang = barangData.find(b => b.kode_barcode === kode);

        if (barang) {
            // Cek apakah barang sudah ada di tabel
            const selects = document.querySelectorAll('select[name="barang_id[]"]');
            let found = false;
            selects.forEach(sel => {
                if (sel.value == barang.id) {
                    // Tambah qty yang sudah ada
                    const qtyInput = sel.closest('tr').querySelector('input[name="qty[]"]');
                    qtyInput.value = parseInt(qtyInput.value) + 1;
                    found = true;
                }
            });

            if (!found) {
                // Cek apakah baris pertama masih kosong
                const firstSelect = document.querySelector('select[name="barang_id[]"]');
                if (!firstSelect.value) {
                    firstSelect.innerHTML = getBarangOptions(barang.id);
                } else {
                    tambahBaris(barang.id, 1);
                }
            }

            document.getElementById('hasilScan').innerHTML = `
                <div class="alert alert-success py-2 mb-0">
                    <i class="bi bi-check-circle"></i> <strong>${barang.nama_barang}</strong><br>
                    <small>Kode: ${barang.kode_barcode} | Stok saat ini: ${barang.stok}</small>
                </div>`;
        } else {
            document.getElementById('hasilScan').innerHTML = `
                <div class="alert alert-danger py-2 mb-0">
                    <i class="bi bi-x-circle"></i> Barang dengan kode <strong>${kode}</strong> tidak ditemukan!<br>
                    <small>Daftarkan dulu di menu Data Barang</small>
                </div>`;
        }
        this.value = '';
        this.focus();
    }
});
</script>
@endsection