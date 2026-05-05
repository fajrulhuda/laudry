<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Customer;

class CucianController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $cucian = DB::table('customers')->get();
        $customer = Customer::all();
        return view('home', ['cucian' => $customer]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('laundry/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'nama' => 'required|string|max:255',
        'noHp' => 'required|string|max:15',
        'alamat' => 'required|string|max:255',
        'berat' => 'required|numeric',
        'harga' => 'required|numeric',
    ]);

    // Create a new instance of the Cucian model
    $cucian = new Cucian;
    $cucian->nama = $request->input('nama');
    $cucian->noHp = $request->input('noHp'); // Changed from noHP to noHp
    $cucian->alamat = $request->input('alamat');
    $cucian->berat = $request->input('berat');
    $cucian->harga = $request->input('harga');

    // Save the new Cucian record to the database
    $cucian->save();

    // Redirect to the home page with a success message
    return redirect('/home')->with('success', 'Data pelanggan berhasil ditambahkan');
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
        //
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
        //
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
