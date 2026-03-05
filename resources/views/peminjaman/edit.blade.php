<x-main-layout :title-page="__('Edit Peminjaman')">

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Edit Peminjaman</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="barang_id" class="form-label">Barang</label>
                <select name="barang_id" id="barang_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}" {{ $peminjaman->barang_id == $barang->id ? 'selected' : '' }}>
                            {{ $barang->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="peminjam" class="form-label">Nama Peminjam</label>
                <input type="text" name="peminjam" class="form-control" 
                       value="{{ old('peminjam', $peminjaman->peminjam) }}" required>
            </div>

            <div class="mb-3">
    <label for="nomor_tlp" class="form-label">Nomor Telepon</label>
    <input type="text" name="nomor_tlp" class="form-control"
           value="{{ old('nomor_tlp', $peminjaman->nomor_tlp) }}" required>
</div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" 
                       value="{{ old('jumlah', $peminjaman->jumlah) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ $peminjaman->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tgl_pinjam" class="form-label">Tanggal Pinjam</label>
                <input type="datetime-local" name="tgl_pinjam" class="form-control" 
                    value="{{ old('tgl_pinjam', \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="mb-3">
                <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                <input type="datetime-local" name="tgl_kembali" class="form-control" 
                    value="{{ old('tgl_kembali', $peminjaman->tgl_kembali ? \Carbon\Carbon::parse($peminjaman->tgl_kembali)->format('Y-m-d\TH:i') : '') }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</x-main-layout>