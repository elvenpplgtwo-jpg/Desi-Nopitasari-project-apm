@extends('layouts.layoutadmin')
@section('content')
                <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Pegawai</h3>
                                <a href="/pegawai/create" class="btn float-right btn-outline-secondary btn-md">
                                    <li class="fa fa-plus"></li> Add Data Pegawai
                                </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NIK</th>
                                            <th>Nama</th>
                                            <th>Jenis_Kelamin</th>
                                            <th>No_Telepon</th>
                                            <th>Alamat</th>
                                            <th>Email</th>
                                            <th>Jabatan</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pegawai as $index => $p)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $p->nik }}</td>
                                            <td>{{ $p->nama }}</td>
                                            <td>{{ $p->jenis_kelamin }}</td>
                                            <td>{{ $p->no_telepon }}</td>
                                            <td>{{ $p->alamat }}</td>
                                            <td>{{ $p->email }}</td>
                                            <td>{{ $p->jabatan }}</td>
                                            <td>
                                                <a href="/pegawai/{{ $p->id }}/edit" class="btn btn-warning btn-xs" title="Edit Pegawai"><li class="fa fa-edit"></li></a>
                                                <a href="" class="btn btn-primary btn-xs" title="Detail Pegawai"><li class="fa fa-list"></li></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </section>
@endsection