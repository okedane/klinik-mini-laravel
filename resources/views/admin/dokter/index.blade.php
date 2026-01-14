<x-app>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18"></h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item active">Dokter</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Daftar Dokter</h4>
                            <button type="button" class="btn btn-primary waves-effect waves-light"
                                data-bs-toggle="modal" data-bs-target="#myModal">Tambah Dokter</button>
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th style="width:20px">No</th>
                            <th>Nama</th>
                            <th>Poli</th>
                            <th>Hari Jadwal</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th style="text-align: center; width: 100px;" class="no-export">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dokters as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->poli->name }}</td>
                                <td>{{ $item->schedule_day }}</td>
                                <td>{{ $item->start_time }}</td>
                                <td>{{ $item->end_time }}</td>
                                <td style="text-align: center; width: 100px;">
                                    <div class="d-flex justify-content-center gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" data-bs-target="#editModal{{ $item->id }}"
                                                data-bs-toggle="modal"
                                                class="btn btn-soft-primary waves-effect waves-light"
                                                style="padding: 3px 6px;">
                                                <i class="mdi mdi-pencil font-size-16 align-middle"></i>
                                            </button>
                                            <form action="{{ route('admin.dokters.destroy', $item->id) }}" method="POST"
                                                id="deleteForm{{ $item->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" style="padding: 3px 6px;"
                                                    class="btn btn-soft-danger waves-effect waves-light"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $item->id }}">
                                                    <i class="mdi mdi-trash-can font-size-16 align-middle"></i>
                                                </button>
                                            </form>
                                            <!-- Modal Konfirmasi Hapus -->
                                            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1"
                                                aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel">
                                                                Konfirmasi Penghapusan</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Apakah Anda yakin ingin menghapus dokter
                                                            <strong>{{ $item->name }}</strong>?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="button" class="btn btn-danger"
                                                                onclick="document.getElementById('deleteForm{{ $item->id }}').submit();">Hapus</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card-body">
                                        <div>
                                            <!-- Edit Modal -->
                                            <div id="editModal{{ $item->id }}" class="modal fade" tabindex="-1"
                                                aria-labelledby="editModalLabel" aria-hidden="true"
                                                data-bs-scroll="true" data-bs-backdrop="static">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel">Edit
                                                                Data Dokter</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form class="needs-validation"
                                                            action="{{ route('admin.dokters.update', $item->id) }}"
                                                            method="POST" novalidate>
                                                            @csrf
                                                            @method('PATCH')
                                                            <div class="modal-body">
                                                                <!-- Nama -->
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="name">Nama</label>
                                                                    <input type="text" class="form-control"
                                                                        id="name" name="name"
                                                                        value="{{ $item->name }}" required>
                                                                    <div class="invalid-feedback">Nama harus diisi.</div>
                                                                </div>
                                                                <!-- Poli -->
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="poli_id">Poli</label>
                                                                    <select class="form-control" id="poli_id" name="poli_id" required>
                                                                        <option value="">Pilih Poli</option>
                                                                        @foreach($polis as $poli)
                                                                            <option value="{{ $poli->id }}" {{ $item->poli_id == $poli->id ? 'selected' : '' }}>{{ $poli->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <div class="invalid-feedback">Poli harus dipilih.</div>
                                                                </div>
                                                                <!-- Hari Jadwal -->
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="schedule_day">Hari Jadwal</label>
                                                                    <select class="form-control" id="schedule_day" name="schedule_day" required>
                                                                        <option value="">Pilih Hari</option>
                                                                        <option value="MON" {{ $item->schedule_day == 'MON' ? 'selected' : '' }}>Senin</option>
                                                                        <option value="TUE" {{ $item->schedule_day == 'TUE' ? 'selected' : '' }}>Selasa</option>
                                                                        <option value="WED" {{ $item->schedule_day == 'WED' ? 'selected' : '' }}>Rabu</option>
                                                                        <option value="THU" {{ $item->schedule_day == 'THU' ? 'selected' : '' }}>Kamis</option>
                                                                        <option value="FRI" {{ $item->schedule_day == 'FRI' ? 'selected' : '' }}>Jumat</option>
                                                                        <option value="SAT" {{ $item->schedule_day == 'SAT' ? 'selected' : '' }}>Sabtu</option>
                                                                        <option value="SUN" {{ $item->schedule_day == 'SUN' ? 'selected' : '' }}>Minggu</option>
                                                                    </select>
                                                                    <div class="invalid-feedback">Hari jadwal harus dipilih.</div>
                                                                </div>
                                                                <!-- Waktu Mulai -->
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="start_time">Waktu Mulai</label>
                                                                    <input type="time" class="form-control"
                                                                        id="start_time" name="start_time"
                                                                        value="{{ $item->start_time }}" required>
                                                                    <div class="invalid-feedback">Waktu mulai harus diisi.</div>
                                                                </div>
                                                                <!-- Waktu Selesai -->
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="end_time">Waktu Selesai</label>
                                                                    <input type="time" class="form-control"
                                                                        id="end_time" name="end_time"
                                                                        value="{{ $item->end_time }}" required>
                                                                    <div class="invalid-feedback">Waktu selesai harus diisi.</div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button"
                                                                    class="btn btn-secondary waves-effect"
                                                                    data-bs-dismiss="modal">Tutup</button>
                                                                <button type="submit"
                                                                    class="btn btn-primary waves-effect waves-light">Simpan Perubahan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div><!-- /.modal -->
                                        </div> <!-- end preview-->
                                    </div><!-- end card-body -->
                                </div><!-- end card -->
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- end cardaa -->
    </div> <!-- end col -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card-body">
                <div>
                    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel"
                        aria-hidden="true" data-bs-scroll="true" data-bs-backdrop="static">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="myModalLabel">Tambah Dokter</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form class="needs-validation" action="{{ route('admin.dokters.store') }}"
                                        method="POST" novalidate>
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label" for="validationCustom01">Nama</label>
                                            <input type="text" class="form-control" id="validationCustom01"
                                                placeholder="Masukkan Nama" name="name" required>
                                            <div class="invalid-feedback">Nama harus diisi</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="poli_id">Poli</label>
                                            <select class="form-control" id="poli_id" name="poli_id" required>
                                                <option value="">Pilih Poli</option>
                                                @foreach($polis as $poli)
                                                    <option value="{{ $poli->id }}">{{ $poli->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Poli harus dipilih</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="schedule_day">Hari Jadwal</label>
                                            <select class="form-control" id="schedule_day" name="schedule_day" required>
                                                <option value="">Pilih Hari</option>
                                                <option value="MON">Senin</option>
                                                <option value="TUE">Selasa</option>
                                                <option value="WED">Rabu</option>
                                                <option value="THU">Kamis</option>
                                                <option value="FRI">Jumat</option>
                                                <option value="SAT">Sabtu</option>
                                                <option value="SUN">Minggu</option>
                                            </select>
                                            <div class="invalid-feedback">Hari jadwal harus dipilih</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="start_time">Waktu Mulai</label>
                                            <input type="time" class="form-control" id="start_time"
                                                name="start_time" required>
                                            <div class="invalid-feedback">Waktu mulai harus diisi</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="end_time">Waktu Selesai</label>
                                            <input type="time" class="form-control" id="end_time"
                                                name="end_time" required>
                                            <div class="invalid-feedback">Waktu selesai harus diisi</div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="reset" class="btn btn-secondary">Reset</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end preview-->
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
</x-app>
