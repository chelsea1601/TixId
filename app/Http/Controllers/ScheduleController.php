<?php

namespace App\Http\Controllers;

use App\Exports\ScheduleExoprt;
use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        // with() : memanggil detail relasi, tidak hanya angka id saja
        // isi with() dari function relasi di model
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }

    public function datatables() {
        $schedules = Schedule::with(['cinema', 'movie']);
        return DataTables::of($schedules)->addIndexColumn()
        ->addColumn('cinema_name', function($schedule) {
            return $schedule->cinema->name;
        })->filterColumn('cinema_name', function($q, $keyword) {
            $q->whereHas('cinema', function($c) use($keyword) {
                $c->where('name', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->addColumn('harga_type', function($schedule){
            return '<span>Rp.'. number_format($schedule->price, 0, ',', '.') .'</span>';
        })
        ->addColumn('action', function($schedule){
            $btnEdit = '<a href="' .route('staff.schedules.edit', $schedule->id). '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' .route('staff.schedules.delete', $schedule->id). '" method="post">
                                ' .@csrf_field() . method_field('DELETE'). '
                                <button type="submit" class="btn btn-danger me-2">Hapus</button>
                            </form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete .'</div>';
        })->rawColumns(['cinema_name','harga_type','movie_title','action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request -> validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karna hours array, yang divalidasi isi itmenya menggunakan (.*)
            // date format : bentuk item arraynya berupa format waktu H:i
            'hours.*' => 'required|date_format:H:i',
        ], [
            'cinema_id.required' => 'Bioskop Harus Dipilih',
            'movie_id.required' => 'Film Harus Dipilih',
            'price.required' => 'Harga Harus Diisi',
            'price.numeric' => 'Harga Harus Diisi Dengan Angka',
            'hours.*.required' => 'Jam Tayang Diisi Minimal 1 Data',
            'hours.*.date_format' => 'Jam Tayang Diisi Dengan Jam:Menit'
        ]);

        // cek apakah data bioskop dam film yang dipilih sudah ada, kalo ada ambil jamnya
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        // value('hours') : dari schedule cmn ambil bagian hours
        // jika belum ada data bioskop dan film, hoursakan Nul ubah menjadi []
        $hoursBefore = $hours ?? [];
        // gabungkan hours sebelumnya dengan hours yang baru akan ditambahkan
        $mergeHours = array_merge($hoursBefore, $request->hours);
        // jika ada jam duplikat, ambil salah satu
        $newHours = array_unique($mergeHours);

        // updateOrCreate([1],[2]) : mengecek bedasarkan array 1, jika ada maka update array 2,jika tidak ada tambahkan data dari array 1 dan 2
        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            'hours' => $newHours,
        ]);
        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Menambahkan Data');
        } else {
            return redirect()->back()->with('error', 'Gagal! Coba Lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ],[
            'price.required' => 'Harga Harus Diisi',
            'price.numeric' => 'Harga Harus Diisi Dengan Angka',
            'hours.*.required' => 'Jam Tayang Harus Diisi',
            'hours.*.date_format' => 'Jam Tayang Harus Dengan Format jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()-with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id) {
        $schedule = Schedule::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $schedule = Schedule::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-Tayangan.xlsx";
        // proses download
        return Excel::download(new ScheduleExoprt, $fileName);
    }

    public function showSeats($scheduleId, $hourId) {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour = $schedule['hours'][$hourId];
        // ambil data kursi dengan kriteria
        // 1. udah di bayar (ada paid_date di ticket payment)
        // 2. tiket dibeli lagi di tgl dan jam sesuai yang di klik
        $seats = Ticket::where('schedule_id', $scheduleId)->whereHas('ticketPayment', function($q){
            // ambil tanggal sekarang
            $date = now()->format('Y-m-d');
            // whereDate : mencari berdasarkan tanggal
            $q->whereDate('paid_date', $date);
        })->whereTime('hour', $hour)->pluck('rows_of_seats');
        // pluck() mengambil data hanya satu column
        // mengganti array dua dimensi jadi satu dimensi
        $seatsFormat = array_merge(...$seats);
        // ... : spread operator, mengeluarkan isi arra. array merge () menggabungkan isi array,
        //  jadi mengeluarkan dari dimensi kedua, digabungkan ke yang pertama
        // dd($seatsFormat);
        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));
    }
}
