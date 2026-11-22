<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class GuestCheckoutTest extends TestCase {
 use RefreshDatabase;
 public function test_guest_can_create_and_pay_order_and_stock_is_decreased(): void {
  $category=Category::create(['code'=>'weapon','name'=>'Игрушечное оружие']);
  $product=Product::create(['category_id'=>$category->id,'name'=>'Тестовый бластер','description'=>'Тест','price'=>100,'quantity'=>5,'is_active'=>true]);
  $this->post(route('cart.add',$product),['quantity'=>2])->assertRedirect();
  $this->post(route('checkout.store'),['customer_name'=>'Тест','customer_email'=>'test@example.com','customer_phone'=>'+70000000000','delivery_method'=>'delivery','delivery_address'=>'Тестовый адрес'])->assertRedirect();
  $order=\App\Models\Order::firstOrFail();
  $this->assertDatabaseHas('orders',['id'=>$order->id,'payment_status'=>'pending','order_status'=>'pending']);
  $this->post(route('orders.pay',$order))->assertOk();
  // Повторное подтверждение не должно списывать товар ещё раз.
  $this->post(route('orders.pay',$order))->assertOk();
  $this->assertDatabaseHas('products',['id'=>$product->id,'quantity'=>3]);
  $this->assertDatabaseHas('orders',['id'=>$order->id,'payment_status'=>'paid','order_status'=>'processing']);
 }
}
