<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminAndOwnerDashboardTest extends TestCase
{
    use DatabaseTransactions;

    private function createUserWithRole(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $email,
            'role' => $role,
            'password' => 'secret123',
        ]);
    }

    public function test_customers_and_guests_cannot_access_admin_owner_or_transaction_endpoints(): void
    {
        $menu = Menu::firstOrFail();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('owner.dashboard'))->assertRedirect(route('login'));
        $this->post(route('orders.store'), [])->assertRedirect(route('login'));

        $customer = $this->createUserWithRole(User::ROLE_CUSTOMER, 'cust.guard@example.com');
        $this->actingAs($customer);

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('owner.dashboard'))->assertForbidden();
        $this->post(route('orders.store'), [])->assertForbidden();
        $this->patch(route('admin.menus.updatePrice', $menu), ['price' => '99k'])->assertForbidden();
    }

    public function test_owner_dashboard_displays_weekly_monthly_yearly_sales_and_transaction_details(): void
    {
        $owner = $this->createUserWithRole(User::ROLE_OWNER, 'owner.report@example.com');
        $doughnut = Menu::where('category', 'doughnut')->firstOrFail();
        $drink = Menu::where('category', 'drink')->firstOrFail();

        // Transaksi minggu ini
        $weekOrder = Order::create([
            'order_number' => 'SD-TEST-WEEK1',
            'customer_name' => 'Rina Pemesan',
            'customer_phone' => '081299988877',
            'order_type' => 'Dine In',
            'payment_method' => 'QRIS',
            'source' => 'Web',
            'total_items' => 3,
            'total_price' => ($doughnut->priceInRupiah() * 2) + $drink->priceInRupiah(),
            'status' => 'Berhasil',
            'sold_at' => now('Asia/Jakarta')->utc(),
        ]);

        OrderItem::create([
            'order_id' => $weekOrder->id,
            'menu_id' => $doughnut->id,
            'menu_name' => $doughnut->name,
            'menu_category' => 'doughnut',
            'menu_img' => $doughnut->img,
            'options' => null,
            'unit_price' => $doughnut->priceInRupiah(),
            'quantity' => 2,
            'subtotal' => $doughnut->priceInRupiah() * 2,
        ]);

        OrderItem::create([
            'order_id' => $weekOrder->id,
            'menu_id' => $drink->id,
            'menu_name' => $drink->name,
            'menu_category' => 'drink',
            'menu_img' => $drink->img,
            'options' => ['ice' => 'Less Ice', 'sugar' => 'Less Sugar'],
            'unit_price' => $drink->priceInRupiah(),
            'quantity' => 1,
            'subtotal' => $drink->priceInRupiah(),
        ]);

        // Transaksi yang dibatalkan tidak boleh dihitung ke pemasukan
        Order::create([
            'order_number' => 'SD-TEST-CANCEL',
            'customer_name' => 'Batal User',
            'customer_phone' => '0811111111',
            'order_type' => 'Take Away',
            'payment_method' => 'Tunai',
            'source' => 'Web',
            'total_items' => 10,
            'total_price' => 500000,
            'status' => 'Dibatalkan',
            'sold_at' => now('Asia/Jakarta')->utc(),
        ]);

        $this->actingAs($owner);

        $expectedFormatted = 'Rp ' . number_format($weekOrder->total_price, 0, ',', '.');

        $this->get(route('owner.dashboard', ['period' => 'week']))
            ->assertOk()
            ->assertSee('Page Owner')
            ->assertSee('Minggu Ini')
            ->assertSee('Bulan Ini')
            ->assertSee('Tahun Ini')
            ->assertSee($expectedFormatted)
            ->assertSee('Rina Pemesan')
            ->assertSee('081299988877')
            ->assertSee('Dine In')
            ->assertSee('QRIS');
    }

    public function test_admin_and_owner_can_add_edit_and_delete_manual_sales(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN, 'admin.tx@example.com');
        $owner = $this->createUserWithRole(User::ROLE_OWNER, 'owner.tx@example.com');
        $doughnut = Menu::where('category', 'doughnut')->firstOrFail();
        $drink = Menu::where('category', 'drink')->firstOrFail();

        // Admin menambah penjualan manual dari luar web
        $this->actingAs($admin);
        $this->post(route('orders.store'), [
            'customer_name' => 'Pelanggan Offline',
            'customer_phone' => '085611223344',
            'order_type' => 'Take Away',
            'payment_method' => 'Tunai',
            'source' => 'Luar Web',
            'status' => 'Berhasil',
            'notes' => 'Beli langsung di kasir',
            'items' => [
                ['menu_id' => $doughnut->id, 'quantity' => 3],
                ['menu_id' => $drink->id, 'quantity' => 1, 'ice' => 'Less Ice', 'sugar' => 'Less Sugar'],
            ],
        ])->assertRedirect();

        $order = Order::where('customer_name', 'Pelanggan Offline')->firstOrFail();
        $this->assertSame('Luar Web', $order->source);
        $this->assertSame(4, $order->total_items);
        $this->assertSame(($doughnut->priceInRupiah() * 3) + $drink->priceInRupiah(), $order->total_price);

        // Owner mengedit transaksi yang salah
        $this->actingAs($owner);
        $this->put(route('orders.update', $order), [
            'customer_name' => 'Pelanggan Offline Revisi',
            'customer_phone' => '085699887766',
            'order_type' => 'Delivery',
            'payment_method' => 'Transfer Bank',
            'source' => 'Luar Web',
            'status' => 'Berhasil',
            'notes' => 'Revisi jumlah',
            'items' => [
                ['menu_id' => $doughnut->id, 'quantity' => 5],
            ],
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame('Pelanggan Offline Revisi', $order->customer_name);
        $this->assertSame('Delivery', $order->order_type);
        $this->assertSame(5, $order->total_items);
        $this->assertSame($doughnut->priceInRupiah() * 5, $order->total_price);

        // Owner menghapus transaksi
        $this->delete(route('orders.destroy', $order))->assertRedirect();
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_admin_can_create_edit_update_price_and_delete_menu_with_photo_upload(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN, 'admin.menu@example.com');
        $this->actingAs($admin);

        $photo1 = UploadedFile::fake()->image('donat_baru.png', 200, 200);
        $photo2 = UploadedFile::fake()->image('donat_revisi.png', 200, 200);
        $uploadedFiles = [];

        try {
            // Tambah menu baru beserta upload foto
            $this->post(route('admin.menus.store'), [
                'name' => 'Donat Speculoos Test',
                'category' => 'doughnut',
                'price' => '16000',
                'desc' => '(Potato donut, lotus glaze)',
                'photo' => $photo1,
            ])->assertRedirect(route('admin.dashboard', ['tab' => 'menu']));

            $menu = Menu::where('name', 'Donat Speculoos Test')->firstOrFail();
            $this->assertSame('16k', $menu->price);
            $this->assertStringStartsWith('menu/donat/', $menu->img);
            $firstFile = public_path('assets/images/' . $menu->img);
            $uploadedFiles[] = $firstFile;
            $this->assertFileExists($firstFile);

            // Edit harga cepat
            $this->patch(route('admin.menus.updatePrice', $menu), [
                'price' => '18k',
            ])->assertRedirect(route('admin.dashboard', ['tab' => 'menu']));

            $menu->refresh();
            $this->assertSame('18k', $menu->price);
            $this->assertSame(18000, $menu->priceInRupiah());

            // Edit menu lengkap dan ganti foto
            $this->put(route('admin.menus.update', $menu), [
                'name' => 'Donat Speculoos Deluxe',
                'category' => 'doughnut',
                'price' => '20000',
                'desc' => '(Potato donut, lotus biscuit)',
                'photo' => $photo2,
            ])->assertRedirect(route('admin.dashboard', ['tab' => 'menu']));

            $menu->refresh();
            $this->assertSame('Donat Speculoos Deluxe', $menu->name);
            $this->assertSame('20k', $menu->price);
            $secondFile = public_path('assets/images/' . $menu->img);
            $uploadedFiles[] = $secondFile;
            $this->assertFileExists($secondFile);
            $this->assertFileDoesNotExist($firstFile);

            // Hapus menu
            $this->delete(route('admin.menus.destroy', $menu))
                ->assertRedirect(route('admin.dashboard', ['tab' => 'menu']));

            $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
            $this->assertFileDoesNotExist($secondFile);
        } finally {
            foreach ($uploadedFiles as $path) {
                if (is_file($path)) {
                    @unlink($path);
                }
            }
        }
    }
}
