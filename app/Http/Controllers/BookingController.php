<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN CREATE BOOKING
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        // Ambil booking yang sudah ada
        // supaya jam yang sudah dibooking bisa diketahui oleh halaman booking.

        $bookings = Booking::select(
            'tanggal',
            'jam'
        )
            ->whereDate('tanggal', '>=', today())
            ->get();

        return view('booking', compact('bookings'));
    }


    /*
    |--------------------------------------------------------------------------
    | DAFTAR BOOKING USER
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Hanya tampilkan booking milik user yang sedang login

        $bookings = Booking::where(
            'user_id',
            Auth::id()
        )
            ->latest()
            ->get();

        return view(
            'bookings.index',
            compact('bookings')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN BOOKING
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDASI DATA
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'layanan' => [
                'required',
                'string',
            ],

            'tanggal' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'jam' => [
                'required',
                'date_format:H:i',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'no_telepon' => [
                'required',
                'string',
                'max:20',
            ],

            'metode_pembayaran' => [
                'required',
                'string',
                'in:Cash,QRIS',
            ],

            'bukti_pembayaran' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | 2. BUKTI PEMBAYARAN QRIS WAJIB
        |--------------------------------------------------------------------------
        */

        if (
            $request->metode_pembayaran === 'QRIS'
            && !$request->hasFile('bukti_pembayaran')
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'bukti_pembayaran' =>
                        'Bukti pembayaran QRIS wajib diupload.'
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. CEK JAM OPERASIONAL
        |--------------------------------------------------------------------------
        |
        | Jam booking tersedia dari 09:00 sampai 17:00.
        |
        */

        $jamBooking = Carbon::createFromFormat(
            'H:i',
            $request->jam
        );

        $jamAwal = Carbon::createFromFormat(
            'H:i',
            '09:00'
        );

        $jamAkhir = Carbon::createFromFormat(
            'H:i',
            '17:00'
        );


        if (
            $jamBooking->lt($jamAwal) ||
            $jamBooking->gt($jamAkhir)
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'jam' =>
                        'Jam booking hanya tersedia dari 09:00 sampai 17:00.'
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 4. CEK JIKA BOOKING HARI INI
        |--------------------------------------------------------------------------
        */

        $tanggalBooking = Carbon::parse(
            $request->tanggal
        );

        if ($tanggalBooking->isToday()) {

            $waktuBooking = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->tanggal . ' ' . $request->jam
            );

            if ($waktuBooking->lessThanOrEqualTo(now())) {

                return back()
                    ->withInput()
                    ->withErrors([
                        'jam' =>
                            'Jam tersebut sudah lewat. Silakan pilih jam lain.'
                    ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | 5. CEK JAM SUDAH DIBOOKING ATAU BELUM
        |--------------------------------------------------------------------------
        */

        $sudahAda = Booking::whereDate(
            'tanggal',
            $request->tanggal
        )
            ->where(
                'jam',
                $request->jam
            )
            ->exists();


        if ($sudahAda) {

            return back()
                ->withInput()
                ->withErrors([
                    'jam' =>
                        'Maaf, jam tersebut sudah dibooking. Silakan pilih jam lain.'
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 6. UPLOAD BUKTI PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $buktiPembayaran = null;

        if ($request->hasFile('bukti_pembayaran')) {

            $buktiPembayaran = $request
                ->file('bukti_pembayaran')
                ->store(
                    'bukti-pembayaran',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | 7. SIMPAN BOOKING
        |--------------------------------------------------------------------------
        */

        Booking::create([

            'user_id' => Auth::id(),

            'layanan' => $request->layanan,

            'tanggal' => $request->tanggal,

            'jam' => $request->jam,

            'nama' => $request->nama,

            'no_telepon' => $request->no_telepon,

            'metode_pembayaran' =>
                $request->metode_pembayaran,

            'bukti_pembayaran' =>
                $buktiPembayaran,

            'status' => 'Menunggu',

        ]);


        /*
        |--------------------------------------------------------------------------
        | 8. BERHASIL
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Booking berhasil dibuat! Silakan tunggu konfirmasi dari ManiPedi Bliss.'
        );
    }
}