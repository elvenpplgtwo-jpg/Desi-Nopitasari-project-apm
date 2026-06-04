<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
        {
            $pegawai = Pegawai::all();

            return view('pages.admin.pegawai.index',[
                'title' => 'APM | Pegawai',
                'header' => 'Pegawai',
                'breadcrumb1' => 'Pegawai',
                'breadcrumb2' => 'Index',
                'pegawai' => $pegawai
            ]);
        }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.admin.pegawai.create',[
             'title'     => 'APM | Pegawai',
            'header'    => 'Pegawai',
            'breadcrumb1'   => 'Pegawai',
            'breadcrumb2'   => 'Create',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
        
        {
            Pegawai::create([
                'nik' => $request->textNik,
                'nama' => $request->textNama,
                'jenis_kelamin' => $request->selectJenisKelamin,
                'no_telepon' => $request->textNoTelepon,
                'alamat' => $request->textAlamat,
                'email' => $request->textEmail,
                'password' => Hash::make($request->textPassword),
                'jabatan' => $request->selectJabatan,
            ]);

            return redirect('/pegawai')->with('success', 'Data berhasil ditambahkan');
        }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
        {
            $pegawai = Pegawai::findOrFail($id);

            return view('pages.admin.pegawai.edit',[
                'title' => 'APM | Pegawai',
                'header' => 'Pegawai',
                'breadcrumb1' => 'Pegawai',
                'breadcrumb2' => 'Edit',
                'pegawai' => $pegawai
            ]);
        }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
        {
            $pegawai = Pegawai::findOrFail($id);

            $pegawai->update([
                'nik' => $request->textNik,
                'nama' => $request->textNama,
                'jenis_kelamin' => $request->selectJenisKelamin,
                'no_telepon' => $request->textNoTelepon,
                'alamat' => $request->textAlamat,
                'email' => $request->textEmail,
                'jabatan' => $request->selectJabatan,
            ]);

            return redirect('/pegawai')->with('success', 'Data berhasil diupdate');
        }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
