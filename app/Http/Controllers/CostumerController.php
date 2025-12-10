<?php

namespace App\Http\Controllers;

use App\Models\Costumer;
use Illuminate\Http\Request;

class CostumerController extends Controller
{
   
    public function index()
    {
        $costumers = Costumer::all();
        return view('costumers.index', compact('costumers'));
    }

   
    public function create()
    {
        return view('costumers.create');
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]);

        Costumer::create($request->all());
        return redirect()->route('costumers.index')->with('succes', 'costumer berhasil didaftarkan');
    }

  
    public function show(string $id)
    {
        //
    }

  
    public function edit(Costumer $costumer)
    {
        return view('costumers.edit', compact('costumer'));
    }

  
    public function update(Request $request, Costumer $costumer)
    {
        $request->validate(([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]));

        $costumer->update($request->all());
        return redirect()->route('costumers.index')->with('succes', 'costumer berhasil diedit');

    }

   
    public function destroy(Costumer $costumer)
    {

        $costumer->delete();
        return redirect()->route('costumers.index')->with('succes', 'costumer berhasil dihapus');
    }
}
