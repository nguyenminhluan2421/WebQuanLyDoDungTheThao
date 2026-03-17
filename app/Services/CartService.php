<?php
namespace App\Services;

use Illuminate\Support\Facades\Redis;
use App\Models\Products;

class CartService{

    protected string $cartKey;

    private function setTTL(){
        // Set TTL cho cart là 7 ngày (604800 giây)
        Redis::expire($this->cartKey, 604800);
    }

    public function __construct(string $userOrSessionId, bool $isUser = true)
    {
        $this->cartKey = $isUser
        ? "cart:user:{$userOrSessionId}"
        : "cart:session:{$userOrSessionId}";

        if (!$isUser) {
            $this->setTTL();
        }
        
    }

    public function add(int $productId, int $quantity){
        
        $product = Products::find($productId);
        if(!$product){
            throw new \Exception("Product not found");
        }


        if ($product->quantity < $quantity) {
            throw new \Exception("Insufficient stock for product ID: {$productId}");
        }

        // Nếu đã có sản phẩm => Tăng số lượng
        // Nếu chưa, thêm mới và add theo amount.
        Redis::hIncrBy($this->cartKey, $productId, $quantity);

        if (str_starts_with($this->cartKey, 'cart:guest:')) {
            $this->setTTL();
        }
    }

    public function update(int $productId, int $quantity){
        $product = Products::find($productId);
        if(!$product){
            throw new \Exception("Product not found");
        }
        if ($quantity <= 0) {
            Redis::hDel($this->cartKey, $productId);
        } else {
            if ($product->quantity < $quantity) {
                throw new \Exception("Insufficient stock for product ID: {$productId}");
            }
            Redis::hSet($this->cartKey, $productId, $quantity);
        }
        if (str_starts_with($this->cartKey, 'cart:guest:')) {
            $this->setTTL();
        }
    }

    public function remove(int $productId){
        Redis::hDel($this->cartKey, $productId);
        if (str_starts_with($this->cartKey, 'cart:guest:')) {
            $this->setTTL();
        }
    }

    public function clear(){

        Redis::del($this->cartKey);

    }

    public function getItems(){

        $cartItems = Redis::hGetAll($this->cartKey);
        $items = [];
        foreach($cartItems as $productId => $quantity){
            $product = Products::find($productId);
            if($product){
                $items[] = [
                    'product' => $product,
                    'quantity' => (int)$quantity,
                    'total_price' => $product->price * (int)$quantity,
                ];
            }
        }
        return $items;

        if (str_starts_with($this->cartKey, 'cart:guest:')) {
            $this->setTTL();
        }
    }
}