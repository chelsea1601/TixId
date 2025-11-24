<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }
    public function datatables() {
        $promos = Promo::query();
        return DataTables::of($promos)->addIndexColumn()
        ->addColumn('promo_type', function($promo){
            if ($promo->type == 'percent') {
                return '<span>'. $promo->discount .'%</span>';
            } else {
                return '<span>Rp.'. number_format($promo->discount, 0, ',', '.') .'</span>';
            }
        })
        ->addColumn('action', function($promo){
            $btnEdit = '<a href="' .route('staff.promos.edit', $promo->id). '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' .route('staff.promos.delete', $promo->id). '" method="post">
                                ' .@csrf_field() . method_field('DELETE'). '
                                <button type="submit" class="btn btn-danger me-2">Hapus</button>
                            </form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete .'</div>';
        })->rawColumns(['promo_type','action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request -> validate([
            'promo_code' => 'required',
            'type' => 'required',
            'discount' => 'required'
        ],[
            'promo_code.required' => 'Kode Promo Wajib Diisi',
            'type.required' => 'Wajib  Memilih Tipe Promo',
            'discount.required' => 'Jumlah Diskon Wajib Diisi',
        ]);

        if ($request->type == 'percent' && $request->discount > 100){
            return back()->withErrors([
                'discount' => 'Diskon persentase tidak boleh melebihi 100.'
            ]);
        } elseif ($request->type == 'rupiah' && $request->discount < 500){
            return back()->withErrors([
                'discount' => 'Diskon minimal untuk Rupiah adalah 500.'
            ]);
        }

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1
        ]);
        if ($createData){
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil membuat data baru!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Cinema::find() => mencari data di route edit cuman 1
        $promos = Promo::find($id);
        // dd() => cek data
        // dd($cinema->toArray());

        return view('staff.promo.edit', compact('promos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request -> validate([
            'promo_code' => 'required',
            'type' => 'required',
            'discount' => 'required|numeric',
        ],[
            'promo_code.required' => 'Kode Promo Wajib Diisi',
            'type.required' => 'Wajib  Memilih Tipe Promo',
            'discount.required' => 'Jumlah Diskon Wajib Diisi'
        ]);

        if ($request->type == 'percent' && $request->discount > 100){
            return back()->withErrors([
                'discount' => 'Diskon persentase tidak boleh melebihi 100.'
            ]);
        } elseif ($request->type == 'rupiah' && $request->discount < 500){
            return back()->withErrors([
                'discount' => 'Diskon minimal untuk Rupiah adalah 500.'
            ]);
        }

        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1
        ]);
        if ($updateData){
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil Mengubah Data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Promo::where('id', $id)->delete();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $promoTrash = Promo::select('id', 'promo_code', 'type', 'discount')->onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id) {
        $promo = Promo::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $promo->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $promo = Promo::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-Promo.xlsx";
        // proses download
        return Excel::download(new PromoExport, $fileName);
    }
}
