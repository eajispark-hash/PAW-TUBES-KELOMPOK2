<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TransactionFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_and_menu_pages_render_cart_controls(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tambah ke Keranjang')
            ->assertSee('Keranjang Belanja')
            ->assertSee('addToCartModal')
            ->assertSee('modalQtyInput')
            ->assertDontSee('api.whatsapp.com');

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Tambah ke Keranjang')
            ->assertSee('Keranjang Belanja')
            ->assertSee('addToCartModal')
            ->assertSee('modalQtyInput')
            ->assertDontSee('api.whatsapp.com');
    }

    public function test_empty_cart_displays_empty_state(): void
    {
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang Kamu Masih Kosong');
    }

    public function test_add_doughnut_and_drink_with_options_then_checkout(): void
    {
        $doughnut = Menu::where('category', 'doughnut')->firstOrFail();
        $drink = Menu::where('category', 'drink')->firstOrFail();

        // Tambah donat ke keranjang
        $this->postJson(route('cart.add'), [
            'menu_id' => $doughnut->id,
            'quantity' => 2,
        ])
            ->assertOk()
            ->assertJsonPath('total_qty', 2);

        // Tambah minuman dengan opsi Less Ice & Less Sugar
        $this->postJson(route('cart.add'), [
            'menu_id' => $drink->id,
            'quantity' => 1,
            'ice' => 'Less Ice',
            'sugar' => 'Less Sugar',
        ])
            ->assertOk()
            ->assertJsonPath('total_qty', 3);

        // Buka tab keranjang dan pastikan produk + opsi muncul
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($doughnut->name)
            ->assertSee($drink->name)
            ->assertSee('Less Ice')
            ->assertSee('Less Sugar');

        // Proses Check Out
        $response = $this->post(route('cart.checkout'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'order_type' => 'Take Away',
            'payment_method' => 'QRIS',
            'notes' => 'Tolong dipisah plastiknya',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect(route('order.success', ['orderNumber' => $order->order_number]));

        $this->assertSame('Budi Santoso', $order->customer_name);
        $this->assertSame(3, $order->total_items);
        $this->assertSame(
            ($doughnut->priceInRupiah() * 2) + $drink->priceInRupiah(),
            $order->total_price
        );

        // Halaman konfirmasi pesanan menampilkan nomor pesanan, status berhasil, item pesanan, dan tombol download receipt PNG
        $this->get(route('order.success', ['orderNumber' => $order->order_number]))
            ->assertOk()
            ->assertSee('Pesanan Berhasil')
            ->assertSee($order->order_number)
            ->assertSee($doughnut->name)
            ->assertSee($drink->name)
            ->assertSee('Less Ice')
            ->assertSee('Less Sugar')
            ->assertSee('Download Receipt (PNG)')
            ->assertSee('Preview Receipt');

        // Pastikan keranjang kembali kosong setelah checkout
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang Kamu Masih Kosong');
    }

    public function test_cart_update_remove_and_clear_return_json_without_redirect(): void
    {
        $doughnut = Menu::where('category', 'doughnut')->firstOrFail();

        $addResp = $this->postJson(route('cart.add'), [
            'menu_id' => $doughnut->id,
            'quantity' => 2,
        ])->assertOk();

        $key = $addResp->json('cart.items.0.key');

        // Tambah jumlah via AJAX PATCH
        $this->patchJson(route('cart.update'), [
            'key' => $key,
            'quantity' => 5,
        ])
            ->assertOk()
            ->assertJsonPath('total_qty', 5)
            ->assertJsonPath('cart.items.0.quantity', 5)
            ->assertJsonPath('cart.total_price', $doughnut->priceInRupiah() * 5);

        // Hapus item via AJAX DELETE
        $this->deleteJson(route('cart.remove'), ['key' => $key])
            ->assertOk()
            ->assertJsonPath('total_qty', 0)
            ->assertJsonCount(0, 'cart.items');

        // Tambah lagi lalu kosongkan keranjang via AJAX DELETE
        $this->postJson(route('cart.add'), [
            'menu_id' => $doughnut->id,
            'quantity' => 1,
        ])->assertOk();

        $this->deleteJson(route('cart.clear'))
            ->assertOk()
            ->assertJsonPath('total_qty', 0);
    }
}
