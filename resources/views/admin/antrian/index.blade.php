<x-app>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Antrian</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active">Antrian</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Alerts --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Filter --}}
            <div class="card mb-3">
                <div class="card-body">
                    {{-- FORM FILTER --}}
                    <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.antrian.index') }}">
                        <div class="col-md-4">
                            <label for="dokter_id" class="form-label">Dokter</label>
                            <select name="dokter_id" id="dokter_id" class="form-select">
                                <option value="">Pilih Dokter</option>
                                @foreach($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" {{ request('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                        {{ $dokter->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control"
                                value="{{ request('tanggal', now()->toDateString()) }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">Tampilkan</button>
                            <button type="button" class="btn btn-success" id="callNextBtn" data-bs-toggle="modal" data-bs-target="#confirmCallModal">
                                Panggil Berikutnya
                            </button>
                        </div>
                    </form>

                    {{-- CONFIRMATION MODAL --}}
                    <div class="modal fade" id="confirmCallModal" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Konfirmasi Panggil Berikutnya</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    Apakah Anda yakin ingin memanggil pasien berikutnya?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form method="POST" action="{{ route('admin.antrian.callNext') }}" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="dokter_id" value="{{ request('dokter_id') }}">
                                        <input type="hidden" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}">
                                        <button type="submit" class="btn btn-success" {{ !request('dokter_id') ? 'disabled' : '' }}>
                                            Panggil
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Tabel Antrian --}}
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th style="width:60px;">No</th>
                                    <th>Pasien</th>
                                    <th>Nomor Antrian</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                    <th style="width:180px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($antrians as $antrian)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $antrian->user->name ?? '-' }}</td>
                                        <td>{{ $antrian->nomor_antrian }}</td>
                                        <td>{{ $antrian->dokter->name ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge
                                                @switch($antrian->status)
                                                    @case('WAITING') bg-secondary @break
                                                    @case('CALLED') bg-info text-dark @break
                                                    @case('DONE') bg-success @break
                                                    @case('CANCELED') bg-danger @break
                                                    @default bg-light text-dark
                                                @endswitch">
                                                {{ $antrian->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST"
                                                action="{{ route('admin.antrian.updateStatus', $antrian) }}"
                                                class="d-flex gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="form-select form-select-sm" required>
                                                    @foreach (['WAITING', 'CALLED', 'DONE', 'CANCELED'] as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $antrian->status === $status ? 'selected' : '' }}>
                                                            {{ $status }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data antrian untuk filter ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app>
