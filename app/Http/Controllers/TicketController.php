<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Auth;
use Illuminate\Support\Facades\Storage;
use QrCode;
use Illuminate\Http\Request;


class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // tiket aktif : sudah dibayar dan berlaku di hari ini atau besok
        // tiket sesuai dengan milik akun yang login
        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $date = now()->format('Y-m-d');
            $q->whereDate('paid_date', '>=', $date);
        })->where('user_id', Auth::user()->id)->get();
        // tiket nonaktif : sudah dibayar dan berlaku di hari ini atau besok
        // tiket sesuai dengan milik akun yang login
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $date = now()->format('Y-m-d');
            $q->whereDate('paid_date', '<', $date);
        })->where('user_id', Auth::user()->id)->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function chart(){
        // ambil data tanggal untuk sumbu x dan jumlah tiket untuk sumbu y
        $tickets = Ticket::whereHas('ticketPayment', function($q){
            // ambil yang paid_date nya uda bukan (<>) null (uda dibayar)
            $q->where('paid_date', '<>', NULL);
        })->get()->groupBy(function($ticket){
            // groupBy : mengelompokan data tiket berdasarkan tanggal pembayaran, untuk dihiutng jumlah tiket di tiap tgl nya
            return \Carbon\Carbon::parse($ticket->ticketPayment->paid_date)->format('Y-m-d');
        })->toArray(); // toArray() : data disajikan dalam bentuk array agar bisa menggunakan fungsi-fungsi array
        // bentuk data : ['2025-11-10' => array :1]
        $labels = array_keys($tickets);
        $data = [];
        // sumbu y mengambil jumlah value bukan isi value, jadi gunakan count() untuk ambil jumlah valuenya
        foreach ($tickets as $value) {
            array_push($data, count($value));
        }
        // dd(vars: $tickets);
        // di proses lewat js, jadi gunakan response()->json()
        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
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
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'tax' => 'required',
            'hour' => 'required',
        ]);

        $creatData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'tax' => $request->tax,
            'hour' => $request->hour,
            'date' => now(),
            'actived' => 0, // sebelum dibayar dinonaktif dlu
        ]);

        // return pake json karena dijalankan lewat JS
        return response()->json([
            'message' => 'Berhasil Membuat Data Ticket',
            'data' => $creatData
        ]);
    }

    public function orderPage($ticketId) {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createQrcode(Request $request){
        $request->validate([
            'ticket_id' => 'required'
        ]);

        $ticket =Ticket::find($request['ticket_id']);
        $kodeQr = 'TICKET-' . $ticket['id'];

        // format : svg/png/jpg dsb (bentuk gambar qrcode)
        // size : ukuran gambat, margin : margin ke kotak luar Qrcode
        // generate : isi qrcode yang akan dibuat
        $qrcode = QrCode::format('svg')->size(30)->margin(2)->generate($kodeQr);

        $filename = $kodeQr . '.svg';
        $folder = 'qrcode/' . $filename;
        // simpan gambar ke storage dengan visibility public. put(lokasi file)
        Storage::disk('public')->put($folder, $qrcode);

        $createData = TicketPayment::create([
            'ticket_id' => $ticket['id'],
            'qrcode' => $folder, // di db disimpan lokasi gambar qr
            'booked_date' => now(),
            'status' => 'process'
        ]);
        // update promo_id pada tickets jika ada promo yang dipilih (bukan null)
        if($request->promo_id != NULL) {
            $promo = Promo::find($request->promo_id);
            if ($promo['type'] == 'percent') {
                $discount = $ticket['total_price'] * $promo['discount'] / 100;
            } else {
                $discount = $promo['discount'];
            }
            $totalPriceNew = $ticket['total_price'] - $discount;
            $ticket->update([
                'total_price' => $totalPriceNew,
                'promo_id' => $request->promo_id
            ]);
        }
        return response()->json([
            'message' => 'Berhasil Membuat Data PEmbayaran Dan Update Promo Tiket!',
            'data' => $ticket
        ]);
    }

    public function paymentPage($ticketId) {
        $ticket = Ticket::where('id', $ticketId)->with('ticketPayment', 'promo')->first();
        // dd($ticket);
        return view('schedule.payment', compact('ticket'));
    }

    public function updateStatusPayment(Request $request, $ticketId) {
        $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
            'status' => 'paid-off',
            'paid_date' => now()
        ]);
        if ($updateData) {
            Ticket::where('id', $ticketId)->update(['actived' => 1]);
        }
        return redirect()->route('tickets.payment.proof', $ticketId);
    }

    public function proofPayment($ticketId) {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo',
        'ticketPayment'])->first();

        return view('schedule.proof-payment', compact('ticket'));
    }

    public function exportPdf($ticketId){
        // data yang dikirm harus berupa array
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])
        ->first()->toArray();

        // untuk inisial nama data yang digunakan pada blade pdf
        view()->share('ticket', $ticket);

        $pdf = Pdf::loadView('schedule.export-pdf', $ticket);
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
    }
    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
