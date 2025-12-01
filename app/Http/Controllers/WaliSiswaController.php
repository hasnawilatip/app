<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class WaliSiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'wali_id'=> 'required|exists:users,id',
            'siswa_id'=> 'required',
        ]);
        
        $siswa= \App\Models\Siswa::find($request->siswa_id);
        $siswa->wali_id=$request->wali_id;
        $siswa->wali_status= 'ok';
        $siswa->save();
        flash('Data Wali Siswa berhasil ditambahkan')->success();
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('operator.wali_show', [
            'title' => 'Detail Wali Siswa',
            'model' => Model::wali()->where('id', $id)->firstOrFail(),
            'siswa' => \App\Models\Siswa::pluck('nama', 'id'),
        ]);
    }

   
    public function update(Request $request, $id)
    {
        $siswa = \App\Models\Siswa::findOrFail($id);
        $siswa->wali_id = null;
        $siswa->wali_status = null;
        $siswa->save();
        flash('Data Wali Siswa berhasil diperbarui')->success();
        return back();
    }

   
}
