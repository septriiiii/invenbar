<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-0 py-3 px-4">
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Nama Lokasi</th>
                        @can('manage lokasi')
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lokasis as $index => $lokasi)
                        <tr class="animate-row">
                            <td class="text-center text-muted fw-semibold">
                                {{ $lokasis->firstItem() + $index }}
                            </td>
                            <td class="fw-medium text-dark ps-3">
                                <i class="fas fa-building text-secondary me-2"></i>
                                {{ $lokasi->nama_lokasi }}
                            </td>
                            @can('manage lokasi')
                                <td class="text-center">
                                    <x-tombol-aksi href="{{ route('lokasi.edit', $lokasi->id) }}" type="edit" />
                                    <x-tombol-aksi href="{{ route('lokasi.destroy', $lokasi->id) }}" type="delete" />
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">
                                <div class="alert alert-danger mb-0 rounded-3">
                                    <i class="fas fa-info-circle me-1"></i> Data lokasi belum tersedia.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
    }

    .card-header h5 {
        font-size: 18px;
        font-weight: 600;
    }

    .table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .table th {
        font-size: 13px;
        text-transform: uppercase;
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }

    .table td {
        font-size: 14px;
        color: #333;
        vertical-align: middle;
    }

    .animate-row {
        transition: background-color 0.25s ease;
    }

    .animate-row:hover {
        background-color: #f5f8ff !important;
    }

    .table-striped > tbody > tr:nth-of-type(odd) {
        background-color: #fcfcfc;
    }

    .table-hover > tbody > tr:hover {
        background-color: #f0f6ff !important;
    }

    .text-primary {
        color: #2563eb !important;
    }
</style>
@endpush
