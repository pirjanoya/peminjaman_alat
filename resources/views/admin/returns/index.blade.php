@extends('admin.layout')

@section('admin-title')
    <i class="fas fa-undo"></i> CRUD Pengembalian
@endsection

@section('admin-content')
<style>
    .table-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow-x: auto;
        margin-bottom: 2rem;
    }

    table {
        margin-bottom: 0;
        width: 100%;
    }

    thead {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.05) 100%);
    }

    thead th {
        color: #333;
        font-weight: 700;
        border: none;
        padding: 1rem;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    tbody td {
        padding: 1rem;
        border-color: rgba(0, 0, 0, 0.05);
    }

    tbody tr:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.02) 100%);
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-top: 2rem;
        margin-bottom: 1.5rem;
    }

    .action-buttons { display: flex; gap: 0.5rem; }
    .btn-sm { padding: 0.5rem 0.8rem; font-size: 0.85rem; border-radius: 6px; border: none; }

    .btn-process {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        cursor: pointer;
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal.show { display: flex; }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .close-modal {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        float: right;
    }
</style>

<h2 class="section-title">
    <i class="fas fa-hourglass-start"></i> Barang yang Masih Dipinjam
</h2>

<div class="table-container">
    @if ($borrowings->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Alat</th>
                    <th>Peminjam</th>
                    <th>Qty</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali Target</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($borrowings as $b)
                    <tr>
                        <td>#{{ $b->id }}</td>
                        <td>{{ $b->tool->name ?? '-' }}</td>
                        <td>{{ $b->pengguna->nama ?? '-' }}</td>
                        <td>{{ $b->quantity }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->borrow_date)->format('d/m/Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($b->expected_return_date)->format('d/m/Y') }}
                            @if (\Carbon\Carbon::parse($b->expected_return_date) < now())
                                <span style="color: #ff6b6b; font-weight: 700;"> (OVERDUE)</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn-sm btn-process" onclick="openModal('modal-{{ $b->id }}')">
                                <i class="fas fa-undo"></i> Proses Kembali
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Return -->
                    <div id="modal-{{ $b->id }}" class="modal">
                        <div class="modal-content">
                            <button type="button" class="close-modal" onclick="closeModal('modal-{{ $b->id }}')">&times;</button>
                            <h3 style="margin-bottom: 1.5rem;">Proses Pengembalian</h3>
                            <form action="{{ route('admin.returns.process', $b) }}" method="POST">
                                @csrf
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Kondisi Alat <span style="color: red;">*</span></label>
                                    <select name="condition" class="form-select" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px;" required>
                                        <option value="">-- Pilih Kondisi --</option>
                                        <option value="good">Baik</option>
                                        <option value="fair">Sedang</option>
                                        <option value="poor">Rusak</option>
                                    </select>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Catatan</label>
                                    <textarea name="notes" class="form-control" rows="3" style="padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px; width: 100%; font-family: inherit;"></textarea>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                        <i class="fas fa-check"></i> Konfirmasi Kembali
                                    </button>
                                    <button type="button" onclick="closeModal('modal-{{ $b->id }}')" style="background: #e0e0e0; color: #333; border: none; padding: 0.8rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 2rem;">
            <p style="color: #999;">Tidak ada barang yang masih dipinjam</p>
        </div>
    @endif
</div>

<h2 class="section-title">
    <i class="fas fa-check-circle"></i> Barang yang Sudah Dikembalikan
</h2>

<div class="table-container">
    @if ($returned->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Alat</th>
                    <th>Peminjam</th>
                    <th>Qty</th>
                    <th>Tgl Kembali</th>
                    <th>Kondisi Saat Kembali</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($returned as $b)
                    <tr>
                        <td>#{{ $b->id }}</td>
                        <td>{{ $b->tool->name ?? '-' }}</td>
                        <td>{{ $b->pengguna->nama ?? '-' }}</td>
                        <td>{{ $b->quantity }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->actual_return_date)->format('d/m/Y H:i') }}</td>
                        <td><span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 600;">{{ ucfirst($b->return_condition ?? '-') }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 2rem;">
            <p style="color: #999;">Belum ada barang yang dikembalikan</p>
        </div>
    @endif
</div>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}
</script>

@endsection
