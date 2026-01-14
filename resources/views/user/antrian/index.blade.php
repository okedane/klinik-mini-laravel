<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Antrian Klinik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: #667eea !important;
            font-weight: 700;
            font-size: 1.4rem;
        }

        .user-info {
            color: #495057;
            font-weight: 500;
        }

        .btn-logout {
            background: #667eea;
            color: white;
            border: none;
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #5568d3;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-title {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            backdrop-filter: blur(10px);
            background: white;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f0f0f0;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            color: #2d3748;
            font-size: 1.05rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-label {
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.65rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-bottom: 2px solid #e2e8f0;
            color: #4a5568;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
            background: #f7fafc;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            color: #2d3748;
            font-size: 0.9rem;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background: #f7fafc;
        }

        .badge {
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
        }

        .badge.bg-warning {
            background: #fbbf24 !important;
            color: #78350f;
        }

        .badge.bg-info {
            background: #3b82f6 !important;
        }

        .badge.bg-success {
            background: #10b981 !important;
        }

        .badge.bg-danger {
            background: #ef4444 !important;
        }

        .btn-sm {
            padding: 0.4rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .btn-danger {
            background: #ef4444;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .text-muted {
            color: #9ca3af !important;
        }

        .queue-number {
            font-size: 1.1rem;
            font-weight: 700;
            color: #667eea;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 1.5rem;
            }

            .card-body {
                padding: 1.25rem;
            }

            .table {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <span class="navbar-brand">🏥 Klinik Sehat</span>

        <div class="d-flex align-items-center">
            <span class="user-info me-3">
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-logout">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="content-wrapper">

    <h3 class="page-title">Dashboard Antrian</h3>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">✕ {{ session('error') }}</div>
    @endif

    {{-- FORM AMBIL ANTRIAN --}}
    <div class="card">
        <div class="card-header">
            Ambil Antrian
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('user.antrian.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Dokter</label>
                    <select name="dokter_id" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>
                        @foreach($dokters as $dokter)
                            <option value="{{ $dokter->id }}">
                                {{ $dokter->name }} | Poli {{ $dokter->poli->name }}
                                ({{ $dokter->schedule_day }}
                                {{ $dokter->start_time }} - {{ $dokter->end_time }})
                            </option>
                        @endforeach
                    </select>
                    @error('dokter_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kunjungan</label>
                    <input type="date"
                           name="tanggal_kunjungan"
                           class="form-control"
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('tanggal_kunjungan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keluhan</label>
                    <textarea name="keluhan"
                              class="form-control"
                              rows="3"
                              placeholder="Minimal 10 karakter"
                              required>{{ old('keluhan') }}</textarea>
                    @error('keluhan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    Ambil Antrian
                </button>
            </form>
        </div>
    </div>

    {{-- RIWAYAT ANTRIAN --}}
    <div class="card">
        <div class="card-header">
            Riwayat Antrian Saya
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Tanggal</th>
                            <th>No Antrian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($antrians as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->dokter->name }}</td>
                            <td>{{ $item->dokter->poli->name }}</td>
                            <td>{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                            <td>
                                <span class="queue-number">{{ $item->nomor_antrian }}</span>
                            </td>
                            <td>
                                <span class="badge
                                    @if($item->status == 'WAITING') bg-warning
                                    @elseif($item->status == 'CALLED') bg-info
                                    @elseif($item->status == 'DONE') bg-success
                                    @else bg-danger @endif">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                @if($item->status == 'WAITING')
                                    <form method="POST" action="{{ route('user.antrian.cancel', $item->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Batalkan antrian?')">
                                            Cancel
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada antrian
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
