<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriPengaduan;

class KategoriPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
        {
            $kategori = KategoriPengaduan::all();

            return view('pages.admin.kategori.index',[
                'title' => 'APM | Kategori',
                'header' => 'Kategori',
                'breadcrumb1' => 'Kategori',
                'breadcrumb2' => 'Index',
                'kategori' => $kategori
            ]);
        }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.admin.kategori.create',[
             'title'     => 'APM | Kategori',
            'header'    => 'Kategori',
            'breadcrumb1'   => 'Kategori',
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
            KategoriPengaduan::create([
                'namakategori' => $request->textNamaKategori,
                'deskripsi' => $request->textDeskripsi
            ]);

            return redirect('/kategori')->with('success', 'Data berhasil ditambahkan');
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
            $kategori = KategoriPengaduan::findOrFail($id);

            return view('pages.admin.kategori.edit',[
                'title' => 'APM | Kategori',
                'header' => 'Kategori',
                'breadcrumb1' => 'Kategori',
                'breadcrumb2' => 'Edit',
                'kategori' => $kategori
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
            $kategori = KategoriPengaduan::findOrFail($id);

            $kategori->update([
                'namakategori' => $request->textNamaKategori,
                'deskripsi' => $request->textDeskripsi
            ]);

            return redirect('/kategori')->with('success', 'Data berhasil diupdate');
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
