<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\User as Model;
use Illuminate\Support\Facades\Form;


class UserController extends Controller
{
    private $viewIndex = 'user_index';
    private $viewCreate = 'user_form';
    private $viewEdit = 'user_form';
    private $viewShow = 'user_show';
    private $routePrefix = 'user';

    public function index()
    {
        return view('operator.'.$this->viewIndex, [
        'model'=> Model::whereDoesntHave('userRoles', function($query) {
                $query->where('role_name', 'wali_murid');
            })
            ->latest()
            ->paginate(50),
            'routePrefix'=>$this->routePrefix,
            'title'=>'Data User'
         ]);
          return view('operator.'.$this->viewCreate, $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'model'=> new Model(),
            'method'=> 'POST',
            'route'=>$this->routePrefix .'.store',
            'button'=>'SIMPAN',
            'title'=>'FORM DATA USER'
        ];
        
        return view('operator.'.$this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $requestdata = $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email,',
            'nohp' => 'required|unique:users,nohp,',
            'akses' => 'required|in:operator,admin',
            'password' => 'required'
        ]);
        
        $requestdata['password'] = bcrypt($requestdata['password']);
        $requestdata['email_verified_at'] = now();
        

        Model::create($requestdata);
        flash('Data berhasil disimpan');
        return redirect()->route('user.index');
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
        $data = [
            'model'=> Model::findorfail($id),
            'method'=> 'PUT',
            'route'=>[$this->routePrefix.'.update',$id],
            'button'=>'UPDATE',
            'title'=> 'FORM DATA USER'
        ];
        return view ('operator.'.$this->viewEdit, $data);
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
         $requestdata = $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email,'.$id,
            'nohp' => 'required|unique:users,nohp,'.$id,
            'akses' => 'required|in:operator,admin',
            'password' => 'nullable'
        ]);
        
        // Log untuk debugging di development
        if (config('app.debug')) {
            \Log::debug('User update data', ['data' => $requestdata, 'user_id' => $id]);
        }
        
        $model = Model::findorfail($id);
        if ($requestdata['password'] == "") {
            unset($requestdata['password']);
        } else {
            $requestdata['password'] = bcrypt($requestdata['password']);
        }
        $model->fill($requestdata);
        $model->save();
        flash('Data berhasil diubah');
        return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model =model::findorfail($id);
        if($model->id == 1){
            flash('Data tidak bisa di hapus')->error();
        }

        $model->delete();
        flash('Data berhasil dihapus');
        return redirect()->route('user.index');
    }
}
