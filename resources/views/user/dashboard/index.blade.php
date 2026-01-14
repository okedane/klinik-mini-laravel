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
            background-color: #f5f6fa;
        }
        .card {
            border-radius: 12px;
        }
        .badge {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Klinik Sehat</span>

        <div class="d-flex">
            <span class="text-white me-3">
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-light">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h3 class="mb-4">Dashboard Antrian</h3>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- FORM AMBIL ANTRIAN --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white">
            <strong>Ambil Antrian</strong>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('antrian.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Dokter</label>
                    <select name="dokter_id" class="form-control" required>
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
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Riwayat Antrian Saya</strong>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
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
                            <strong>{{ $item->nomor_antrian }}</strong>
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
                                <form method="POST" action="{{ route('antrian.cancel', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Batalkan antrian?')">
                                        Cancel
                                    </button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada antrian
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
