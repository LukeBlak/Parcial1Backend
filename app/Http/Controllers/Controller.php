<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}

public function index(Request $request)
    {
        $books = Book :: query ()
        -> when(
            $request->has('Titulo'),
            fn($query)=> $query->where('Titulo', 'like', '%'.$request->input('Titulo'.'%'))
        )-> when(
            $request->has('ISBN'),
            fn($query)=> $query->where('ISBN', 'like', '%'.$request->input('ISBN'.'%'))
        )->when(
            $request->boolean('disponible'), 
            fn ($query) => $query->Onlydisponible()
        )
        ->get();
        
        return booksResource::collection($books);
    }

    public function bandera($id){
        $books = Book :: Onlydisponible()->find($id);

        if($copiasEstado = 'disponible'){
            return response()->json([
                'message' => 'Libro disponible',
                'books' => $books
            ], 200);
        }

        return response()->json([
            'message' => 'Libro no dispoible'
        ], 404)
    }


    public function devolucion(devolucionBookRequest $loan_id)
    {
        $loan = Loan::query()
        ->when(
            $data = $request

            if($CopiasEstado = 'no disponible'){
                $CopiasEstado = 'disponible',
                $CopiasDisponibles += 1
                return response()->json([
                    'message' => 'El libro fue devuelto con exito'
                ], 220)
            } elseif($CopiasEstado = 'disponible'){
                $CopiasDisponibles += 1
                return response()->json([
                    'message' => 'El libro fue devuelto con exito'
                ], 220)
            } elseif($CopiasTotales = $CopiasDisponibles){
                return response()->json([
                    'message' => 'El libro ya fue devuelto'
                ], 422)
            }  
        )



    }
