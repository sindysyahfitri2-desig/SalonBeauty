<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN KONTAK
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('contact');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PESAN KONTAK
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',

            'email' => 'required|email|max:255',

            'no_telepon' => 'nullable|string|max:20',

            'subjek' => 'required|string|max:255',

            'pesan' => 'required|string',
        ]);


        Contact::create([
            'nama' => $request->nama,

            'email' => $request->email,

            'no_telepon' => $request->no_telepon,

            'subjek' => $request->subjek,

            'pesan' => $request->pesan,

            'status' => 'Belum Dibaca',
        ]);


        return back()->with(
            'success',
            'Pesan berhasil dikirim! Terima kasih sudah menghubungi ManiPedi Bliss.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - LIHAT PESAN
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $contacts = Contact::latest()->get();

        return view('admin.contacts.index', compact('contacts'));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - BACA PESAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $contact = Contact::findOrFail($id);

        // otomatis menjadi sudah dibaca
        $contact->update([
            'status' => 'Sudah Dibaca',
        ]);

        return view('admin.contacts.show', compact('contact'));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - HAPUS PESAN
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->delete();

        return back()->with(
            'success',
            'Pesan berhasil dihapus.'
        );
    }
}