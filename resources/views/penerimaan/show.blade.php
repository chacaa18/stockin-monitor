@extends('layout')
@section('title', 'Detail Penerimaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">

                {{-- Header Nota --}}
                <div class="text-center mb-4" id="notaCetak">
                    <h5 class="fw-bold">TOKO TARIS >-<</h5>
                    <p class="text-muted mb-0" style="font-size:13px">Sistem Monitoring Barang Masuk</p>
                    <hr>
                    <h6>BUKTI PENERIMAAN BARANG</h6>
                </div>

                {{-- Info Nota --}}
                <table class="table table-borderless" style="font-size:14px">
                    <tr>
                        <td style="width:130px" class="text-muted">No. Nota</td>
                        <td>: <strong>{{ $penerimaan->nomor_nota }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>: {{ \Carbon\Carbon::parse($penerimaan->tanggal)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Supplier</td>
                        <td>: {{ $penerimaan->supplier ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>: {{ $penerimaan->keterangan ?? '-' }}</td>
                    </tr>
                </table>

                <hr>

                {{-- Daftar Barang --}}
                <h6 class="mb-3">Daftar Barang Diterima</h6>
                <table class="table table-bordered" style="font-size:14px">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Harga Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penerimaan->detail as $i => $d)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $d->barang->nama_barang }}</td>
                            <td>{{ $d->qty }}</td>
                            <td>{{ $d->barang->satuan }}</td>
                            <td>{{ $d->harga_satuan ? 'Rp ' . number_format($d->harga_satuan, 0, ',', '.') : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr>
                <p class="text-center text-muted" style="font-size:12px">Diterima oleh: {{ Auth::user()->name }}</p>

                <!-- Tombol aksi -->
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('penerimaan.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button onclick="cetakNota()" class="btn btn-primary">
                        <i class="bi bi-printer"></i> Cetak Nota
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function cetakNota() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const topbar = document.querySelector('.topbar');
    const btnArea = document.querySelector('.d-flex.justify-content-between');

    sidebar.style.display = 'none';
    mainContent.style.marginLeft = '0';
    topbar.style.display = 'none';
    btnArea.style.display = 'none';

    window.print();

    sidebar.style.display = '';
    mainContent.style.marginLeft = '';
    topbar.style.display = '';
    btnArea.style.display = '';
}
</script>
@endsection