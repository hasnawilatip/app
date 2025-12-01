<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Biaya;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use App\Models\TagihanDetail;
use App\Models\Tagihan as Model;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\StoreTagihanRequest;

class TagihanController extends Controller
{
    private $viewIndex = 'tagihan_index';
    private $viewCreate = 'tagihan_form';
    private $viewEdit = 'tagihan_form';
    private $viewShow = 'tagihan_show';
    private $routePrefix = 'tagihan';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $models = Model::with('user','siswa','tegihanDetails')->latest()
                ->whereMonth('tanggal_tagihan', $request->bulan)
                ->whereYear('tanggal_tagihan', $request->tahun)
                ->paginate(50);
        } else {
            $models = Model::with('user','siswa')->paginate(50);
        }

        return view('operator.' . $this->viewIndex, [
            'models' => $models,
            'routePrefix' => $this->routePrefix,
            'title' => 'Data Tagihan'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $siswas = Siswa::select('angkatan', 'kelas')->distinct()->get();
        $data = [
            'model' => new Model(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'FORM DATA TAGIHAN',
            'angkatan' => $siswas->unique('angkatan')->pluck('angkatan', 'angkatan'),
            'kelas' => $siswas->unique('kelas')->pluck('kelas', 'kelas'),
            'biaya' => Biaya::get(), // atau Biaya::select(...)->get() jika ingin kolom tertentu
        ];
        
        
        return view('operator.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTagihanRequest  $request
     * @return \Illuminate\Http\Response
     */
    
    public function store(StoreTagihanRequest $request)
    {
        $requestData = $request->validated();
        $biayaIdsArray = $requestData['biaya_id'];
        $siswa = Siswa::query();

        if ($requestData['kelas'] != '') {
            $siswa->where('kelas', $requestData['kelas']);
        }

        if ($requestData['angkatan'] != '') {
            $siswa->where('angkatan', $requestData['angkatan']);
        }

        $siswa = $siswa->get();
        foreach ($siswa as $itemSiswa) {
            $biaya = Biaya::whereIn('id', $biayaIdsArray)->get();
                unset($requestData['biaya_id']);
                $requestData['siswa_id']=$itemSiswa->id;
                $requestData['status']='baru';
                $tanggalTagihan=Carbon::parse($requestData['tanggal_tagihan']);
                $bulanTagihan=$tanggalTagihan->format('m');
                $tahunTagihan=$tanggalTagihan->format('Y');
                $cekTagihan = Model::where('siswa_id', $itemSiswa->id)
                    ->whereMonth('tanggal_tagihan', $bulanTagihan)
                    ->whereYear('tanggal_tagihan', $tahunTagihan)
                    ->first();
                
                if ($cekTagihan == null) {
                    $tagihan=Model::create($requestData);
                    foreach ($biaya as $itemBiaya) {
                        
                        $detail=TagihanDetail::create([
                            'tagihan_id'=>$tagihan->id,
                            'keterangan'=>$itemBiaya->nama,
                            'jumlah'=>$itemBiaya->jumlah,
                        ]);
                    
                    }
                    
                }
           
        }

        // Log data untuk debugging di development
        if (config('app.debug')) {
            Log::debug('Tagihan store data', ['request_data' => $requestData]);
        }
        
        flash('Data tagihan berhasil disimpan.')->success();
        return back();
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tagihan  $tagihan
     * @return \Illuminate\Http\Response
     */
    public function show(Model $request,$id)
    {
        $tagihan = Tagihan::with('pembayaran')->findOrFail($id);
        $data['tagihan']=$tagihan;
        $data['siswa']=$tagihan->siswa;
        $data['periode']=Carbon::parse($tagihan->tanggal_tagihan)->translatedFormat('F Y');
        $data['model']=new Pembayaran();
        return view('operator.'.$this->viewShow, $data);
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tagihan  $tagihan
     * @return \Illuminate\Http\Response
     */
    public function edit(Model $tagihan)
    {
        $data = [
            'model' => $tagihan,
            'route' => 'tagihan.update',
            'method' => 'PUT',
            'title' => 'Edit Tagihan',
            'biayas' => Biaya::all(),
            'siswas' => Siswa::all(),
        ];
        
        return view($this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tagihan  $tagihan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Model $tagihan)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal_tagihan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:belum_bayar,sudah_bayar,nunggak'
        ]);

        $tagihan->update($request->all());

        flash('Data berhasil diperbarui')->success();
        return redirect()->route('tagihan.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tagihan  $tagihan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Model $tagihan)
    {
        if ($tagihan->id == 1) {
            flash('Data tidak bisa di hapus')->error();
            return redirect()->route('tagihan.index');
        }

        $tagihan->delete();
        flash('Data berhasil dihapus')->success();
        return redirect()->route('tagihan.index');
    }
}
