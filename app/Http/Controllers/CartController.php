<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;

class CartController extends Controller
{
    protected function getCartService(Request $request): CartService
    {
        if ($request->user()) {
            return new CartService($request->user()->id, true);
        } else {
            $sessionId = $request->session()->getId();
            return new CartService($sessionId, false);
        }
    }

    public function index(Request $request){
        try{
            $cart = $this->getCartService($request);
            return response()->json([
                'sesion_id' => $request->session()->getId(),
                'status' => 'success',
                'data' =>
                $cart->getItems()], 200);
        }
        catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => []
            ], 400);
        }
    }

    public function add(Request $request){
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);
        try{
            $cart = $this->getCartService($request);
            $cart->add($request->input('product_id'), $request->input('quantity'));
            return response()->json([
                'status' => 'success',
                'message' => 'Product added to cart'
            ], 200);
        }
        catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function update(Request $request){
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0'
        ]);

        try{
            $cart = $this->getCartService($request);
            $cart->update($request->input('product_id'), $request->input('quantity'));
            return response()->json([
                'status' => 'success',
                'message' => 'Cart updated successfully'
            ], 200);
        }
        catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function remove(Request $request){
        // $request->validate([
        //     'product_id' => 'required|integer'
        // ]);

        try{
            $cart = $this->getCartService($request);
            $productId = (int)$request->route('productId');
            $cart->remove($productId);
            return response()->json([
                'status' => 'success',
                'message' => 'Product removed from cart'
            ], 200);
        }
        catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
    public function clear(Request $request){
        try{
            $cart = $this->getCartService($request);
            $cart->clear();
            return response()->json([
                'status' => 'success',
                'message' => 'Cart cleared successfully'
            ], 200);
        }
        catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}