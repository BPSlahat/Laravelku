@extends('layouts.app')

@section('content')

<style>
    body{
        background: linear-gradient(135deg,#dfe9f3,#ffffff);
        min-height:100vh;
    }

    .main-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,0.12);
    }

    .card-header-custom{
        background:linear-gradient(135deg,#0d6efd,#36c2ff);
        color:white;
        padding:20px;
    }

    .title-text{
        font-size:26px;
        font-weight:700;
    }

    .subtitle{
        font-size:14px;
        opacity:.9;
    }

    .btn-add{
        background:white;
        color:#0d6efd;
        font-weight:600;
        border-radius:10px;
        padding:8px 15px;
    }

    .btn-add:hover{
        transform:scale(1.05);
    }

    table{
        border:2px solid #cfd8e3;
        border-collapse:collapse;
    }

    th,td{
        border:1px solid #cfd8e3 !important;
        padding:14px !important;
    }

    thead th{
        background:#eaf4ff;
        text-align:center;
        font-weight:700;
    }

    tbody tr:hover{
        background:#f8fbff;
    }

    .badge-jam{
        background:#d1ecff;
        color:#0077b6;
        padding:8px 14px;
        border-radius:20px;
        font-size:13px;
    }

    .btn-action{
        border-radius:8px;
        padding:6px 12px;
        font-size:13px;
    }

    .empty-data{
        padding:25px;
        color:gray;
        font-style:italic;
    }
</style>

<div class="container py-4">

    <div class="card main-card">

        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">

            <div>
                <div class="title-text">
                    <i class="bi bi-file-earmark-text-fill"></i>
                    Data Izin Keluar Kantor Pada Saat Jam Kerja
                </div>

                <div class="subtitle">
                    Badan Pusat Statistik Kabupaten Lahat
                </div>
            </div>

            <a href="/izin/create" class="btn btn-add shadow-sm">
                <i class="bi bi-plus-circle-fill"></i> Tambah Izin
            </a>

        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th><i class="bi bi-hash"></i></th>
                            <th><i class="bi bi-person-fill"></i> Nama</th>
                            <th><i class="bi bi-credit-card-fill"></i> NIP</th>
                            <th><i class="bi bi-chat-left-text-fill"></i> Alasan</th>
                            <th><i class="bi bi-calendar-event-fill"></i> Tanggal</th>
                            <th><i class="bi bi-box-arrow-right"></i> Jam Keluar</th>
                            <th><i class="bi bi-box-arrow-in-left"></i> Jam Kembali</th>
                            <th><i class="bi bi-gear-fill"></i></th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $index => $d)

                        <tr>

                            <td class="text-center">{{ $index+1 }}</td>

                            <td><strong>{{ $d->nama }}</strong></td>

                            <td>{{ $d->nip }}</td>

                            <td>{{ $d->alasan }}</td>

                            <td>{{ $d->tanggal }}</td>

                            <td class="text-center">
                                <span class="badge-jam">
                                    {{ $d->jam_keluar }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge-jam">
                                    {{ $d->jam_kembali ?? '-' }}
                                </span>
                            </td>

                            <td class="text-center">

                                <a href="/izin/edit/{{ $d->id }}"
                                   class="btn btn-warning btn-sm btn-action">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="/izin/delete/{{ $d->id }}"
                                   class="btn btn-danger btn-sm btn-action"
                                   onclick="return confirm('Yakin ingin hapus data ini?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center empty-data">
                                <i class="bi bi-database-x"></i>
                                Belum ada data izin
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection