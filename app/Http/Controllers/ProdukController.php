<?php

namespace App\Http\Controllers;

use App\Models\produk;
use Exception;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json([
            'status' => "success",
            'message' => 'List of produk retrieved successfully',
            'data' => produk::all()
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            $request->validate([
                'nama_produk'=>"required|string|min:3",
                'harga'=>"required|numeric|min:1000",
                'stok'=>"required|numeric|min:0"
            ]);

            $produk = produk::create($request->all());

            return response()->json([
                'status' => "success",
                'message' => 'Data Created successfully',
                'data' => $produk
            ], 201);

        }catch(\Exception $e){

            return response()->json([
                'status' => "error",
                'message' => 'Internal Server Eror',
                'data' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\produk  $produk
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try{
            $produk = produk::find($id);

            if(!$produk){
                return response()->json([
                    'status' => "error",
                    'message' => 'produk not found',
                    'data' => []
                ], 404);
            }

            return response()->json([
                'status' => "success",
                'message' => 'produk retrieved successfully',
                'data' => $produk
            ], 200);

        }catch(\Exception $e){

            return response()->json([
                'status' => "error",
                'message' => 'Internal Server Eror',
                'data' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\produk  $produk
     * @return \Illuminate\Http\Response
     */
    public function edit(produk $produk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\produk  $produk
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try{

            $produk = produk::findOrFail($id);

            $request->validate([
                'nama_produk'=>"required|string|min:3",
                'harga'=>"required|numeric|min:1000",
                'stok'=>"required|numeric|min:0"
            ]);

            $produk->update($request->all());

            return response()->json([
                'status' => "success",
                'message' => 'produk updated successfully',
                'data' => $produk
            ], 201);

        }catch(\Exception $e){

            return response()->json([
                'status' => "error",
                'message' => 'Internal Server Eror',
                'data' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\produk  $produk
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{

            return response()->json([
                'status' => "success",
                'message' => 'produk Delete successfully',
                'data' => produk::destroy($id)
            ], 201);

        }catch(\Exception $e){

            return response()->json([
                'status' => "error",
                'message' => 'Internal Server Eror',
                'data' => $e->getMessage()
            ], 500);

        }
    }
}
