@extends('layout')
@section('title', 'Data Penerimaan Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">Daftar Penerimaan Barang</h5>
        <small class="text-muted">Total: {{ $penerimaan->total() }} transaksi</small>
    </div>
    <a href="{{ route('penerimaan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Penerimaan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No. Nota</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Total Item</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penerimaan as $item)
                <tr>
                    <td class="ps-3 fw-500">{{ $item->nomor_nota }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $item->supplier ?? '-' }}</td>
                    <td>
                        <span class="badge badge-success px-2 py-1">
                            {{ $item->detail->count() }} jenis barang
                        </span>
                    </td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        <div style="display:flex; gap:6px">
    <a href="{{ route('penerimaan.show', $item->id) }}" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-eye"></i> Detail
    </a>
    <form action="{{ route('penerimaan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus penerimaan ini?')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size:32px"></i>
                        <p class="mt-2">Belum ada data penerimaan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $penerimaan->links() }}
</div>
@endsection