<?php

namespace App\Http\Controllers;

use App\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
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
        // Customer::create([
        //     'nama' => $request->nama,
        //     'noHp' => $request->noHp,
        //     'alamat' => $request->alamat,
        //     'berat' => $request->berat,
        //     'harga' => $request->harga
        // ]);

        Customer::create($request->all());

        return redirect('/home')->with('status', 'Data Pelanggan Berhasil Ditambahkan!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function show(Customer $customer)
    {
        return view('laundry/detail', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit(Customer $customer)
    {
        return view('laundry/edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Customer $customer)
    {
        // $request->validate([
        //     'nama' => 'required',
        //     'noHp' => 'required',
        //     'alamat' => 'required',
        //     'berat' => 'required|numeric',
        //     'harga' => 'required|numeric',
        // ]);

        // $customer->update($request->all());
        
        Customer::where('id', $customer->id)
                ->update([
                    'nama' => $request->nama,
                    'noHp' => $request->noHp,
                    'alamat' => $request->alamat,
                    'berat' => $request->berat,
                    'harga' => $request->harga
                ]);

        return redirect('/home')->with('status', 'Data Pelanggan Berhasil Diupdate!!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Customer $customer)
    {
        Customer::destroy($customer->id);

        return redirect('/home')->with('status', 'Data Pelanggan Telah Selesai!!');
    }
}
