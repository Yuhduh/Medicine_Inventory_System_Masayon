<?php

namespace App\Http\Controllers;

use App\Models\medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicine = medicine::all();
        return view('medicine', compact('medicine'));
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
        medicine::create([
            'medicine_name'=>request('medicine_name'),
            'generic_name'=>request('generic_name'),
            'category'=>request('category'),
            'quantity'=>request('quantity'),
            'expiration_date'=>request('expiration_date'),
            'price'=>request('price'),
            'status'=>request('status'),
        ]);
        return redirect('medicine');
    }

    /**
     * Display the specified resource.
     */
    public function show(medicine $medicine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(medicine $medicine)
    {
        $medicine = medicine::findOrFail($medicine->id);
        return view('medicine-edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, medicine $medicine)
    {
        $medicine = medicine::findOrFail($medicine->id)->update([
            'medicine_name'=>request('medicine_name'),
            'generic_name'=>request('generic_name'),
            'category'=>request('category'),
            'quantity'=>request('quantity'),
            'expiration_date'=>request('expiration_date'),
            'price'=>request('price'),
            'status'=>request('status'),
        ]);
        return redirect('medicine');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(medicine $medicine)
    {
        $medicine = medicine::findOrFail($medicine->id)->delete();
        return redirect('medicine');
    }
}
