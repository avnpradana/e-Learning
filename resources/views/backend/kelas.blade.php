@extends('layout')

@section('konten')
<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header pb-0">
            <div class="row">
                <div class="col-6 d-flex align-items-center">
                    <div class="card-header pb-0 p-1">
                        <h6 class="mb-1">Kelas</h6>
                        <p class="text-sm">Architects design houses</p>
                    </div>
                </div>
                @if( auth()->user()->role == 'admin')
                <div class="col-6 text-end">
                    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="fas fa-plus me-1"></i> Add New Kelas
                    </button>
                </div>
                @endif
            </div>
        </div>

        <div class="card-body p-3">
            <div class="row">
                @foreach ($kelas as $kelas )
                <div class="col-xl-3 col-md-6 mb-xl-0 mb-4">
                    <div class="card card-blog card-plain">
                        <div class="position-relative">
                            <a class="d-block">
                                <img src="{{ $kelas->avatar ? asset('storage/'.$kelas->avatar) : asset('assets/img/default-avatar.png') }}"
                                    alt="img-blur-shadow" class="img-fluid shadow border-radius-md">
                            </a>
                        </div>
                        <div class="card-body px-1 pb-0">

                            <a href="javascript:;">
                                <h5 class="font-weight-bolder">
                                    {{$kelas->nama_kelas}}
                                </h5>
                            </a>
                            <p class="mb-4 text-sm">
                                {{ $kelas->deskripsi }}
                            </p>
                            <div class="d-flex align-items-center justify-content-between">

                                <a href="{{ route('kelas.mapel.detail', ['id' => $kelas->id]) }}" class="btn btn-outline-primary btn-sm mb-0">Lihat Kelas</a>

                                <div class="avatar-group mt-2">
                                    <a href="javascript:;" class="avatar avatar-xs rounded-circle"
                                        data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Elena Morison"
                                        data-bs-original-title="Elena Morison">
                                        <img alt="Image placeholder" src="../assets/img/team-1.jpg">
                                    </a>
                                    <a href="javascript:;" class="avatar avatar-xs rounded-circle"
                                        data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Ryan Milly"
                                        data-bs-original-title="Ryan Milly">
                                        <img alt="Image placeholder" src="../assets/img/team-2.jpg">
                                    </a>
                                    <a href="javascript:;" class="avatar avatar-xs rounded-circle"
                                        data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Nick Daniel"
                                        data-bs-original-title="Nick Daniel">
                                        <img alt="Image placeholder" src="../assets/img/team-3.jpg">
                                    </a>
                                    <a href="javascript:;" class="avatar avatar-xs rounded-circle"
                                        data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Peterson"
                                        data-bs-original-title="Peterson">
                                        <img alt="Image placeholder" src="../assets/img/team-4.jpg">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach


            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kelas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kelas" class="form-label">Name</label>
                        <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="deskripsi" class="form-control" id="deskripsi" name="deskripsi" required>
                    </div>
                    <div class="mb-3">
                        <label for="avatar" class="form-label">Avatar (optional)</label>
                        <input class="form-control" type="file" id="avatar" name="avatar" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
