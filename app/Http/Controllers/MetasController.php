<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MetasController extends Controller
{
    public function index(){
        return redirect()->route('metas.show');
    }

    public function store(Request $request){
        
        $allowedTipoMeta = [
            'Grande',
            'Media',
            'Facil'
        ];
        $request->validate([
            'meta' => 'required|max:255',
            'tipoMeta' => ['required',
                            Rule::in($allowedTipoMeta)]
        ]);

        Meta::create([
            'meta' => $request->meta,
            'tipoMeta' => $request->tipoMeta
        ]);
        
        return redirect()->route('metas.create');

    }

    public function create(Request $request){
        return view ('metas.form');
    }

    public function show($id){
        return view ('#');
    }


}
