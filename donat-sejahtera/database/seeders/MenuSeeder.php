<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $doughnuts = [
            ['name' => 'Kampoeng', 'price' => '7k', 'desc' => '(Potato donut, icing sugar)', 'img' => 'menu/donat/kampoeng.png'],
            ['name' => 'Keju Parut', 'price' => '10k', 'desc' => '(Potato donut, buttercream, cheddar cheese)', 'img' => 'menu/donat/keju_parut.png'],
            ['name' => 'Meises Coklat', 'price' => '7k', 'desc' => '(Potato donut, buttercream, chocolate meises)', 'img' => 'menu/donat/meises_coklat.png'],
            ['name' => 'Meises Rainbow', 'price' => '7k', 'desc' => '(Potato donut, buttercream, colorful meises)', 'img' => 'menu/donat/meises_rainbow.png'],
            ['name' => 'Meises Pink', 'price' => '7k', 'desc' => '(Potato donut, buttercream, strawberry meises)', 'img' => 'menu/donat/meises_pink.png'],
            ['name' => 'Meises Taro', 'price' => '7k', 'desc' => '(Potato donut, buttercream, taro meises)', 'img' => 'menu/donat/meises_taro.png'],
            ['name' => 'Glaze Choco', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, chocolate meises)', 'img' => 'menu/donat/glaze_choco.png'],
            ['name' => 'Tiramisu', 'price' => '8k', 'desc' => '(Potato donut, glaze tiramisu)', 'img' => 'menu/donat/tiramisu.png'],
            ['name' => 'Crumb Matcha', 'price' => '8k', 'desc' => '(Potato donut, glaze matcha, matcha crumb)', 'img' => 'menu/donat/crumb_matcha.png'],
            ['name' => 'Crumb Velvet', 'price' => '8k', 'desc' => '(Potato donut, glaze white, velvet crumb)', 'img' => 'menu/donat/crumb_velvet.png'],
            ['name' => 'Spikel Choco', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, choco stick, sprinkle)', 'img' => 'menu/donat/spikel_choco.png'],
            ['name' => 'Peanut', 'price' => '8k', 'desc' => '(Potato donut, buttercream, crushed peanut)', 'img' => 'menu/donat/peanut.png'],
            ['name' => 'Choco Mint', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, mint meises)', 'img' => 'menu/donat/choco_mint.png'],
            ['name' => 'Marshmallow', 'price' => '8k', 'desc' => '(Potato donut, glaze choco, marshmallow, sprinkle)', 'img' => 'menu/donat/marshmallow.png'],
            ['name' => 'Glaze Strawberry', 'price' => '8k', 'desc' => '(Potato donut, glaze strawberry, colorful meises)', 'img' => 'menu/donat/glaze_strawberry.png'],
            ['name' => 'Landak', 'price' => '12k', 'desc' => '(Potato donut, glaze dark choco, choco chips)', 'img' => 'menu/donat/landak.png'],
            ['name' => 'Cheezy', 'price' => '12k', 'desc' => '(Potato donut, crunchy cheese spread, cheese slice)', 'img' => 'menu/donat/cheezy.png'],
            ['name' => 'Abon', 'price' => '15k', 'desc' => '(Potato donut, mayonaise, real beef floss)', 'img' => 'menu/donat/abon.png'],
            ['name' => 'Almond', 'price' => '12k', 'desc' => '(Potato donut, glaze white, roasted slice almond)', 'img' => 'menu/donat/almond.png'],
            ['name' => 'Choco Rainbow', 'price' => '12k', 'desc' => '(Potato donut, glaze dark chocolate, roasted slice almond)', 'img' => 'menu/donat/choco_rainbow.png'],
            ['name' => 'Chocolate', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, chocolate filling)', 'img' => 'menu/donat/chocolate.png'],
            ['name' => 'Vanilla', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, vanilla filling)', 'img' => 'menu/donat/vanilla.png'],
            ['name' => 'Matcha', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, matcha filling)', 'img' => 'menu/donat/matcha.png'],
            ['name' => 'Strawberry', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, strawberry filling)', 'img' => 'menu/donat/strawberry.png'],
            ['name' => 'Lotus Crunchy', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, lotus biscuit, choco crunchy filling)', 'img' => 'menu/donat/lotus_crunchy.png'],
            ['name' => 'Blueberry', 'price' => '12k', 'desc' => '(Potato bomboloni, icing sugar, blueberry filling)', 'img' => 'menu/donat/blueberry.png'],
            ['name' => 'Cookies N Cream', 'price' => '15k', 'desc' => '(Potato donut, white chocolate, oreo crumb)', 'img' => 'menu/donat/cookies_n_cream.png'],
            ['name' => 'Nutty Choco', 'price' => '15k', 'desc' => '(Potato donut, milk chocolate, cashew)', 'img' => 'menu/donat/nutty_choco.png'],
            ['name' => 'Creme Brulee', 'price' => '15k', 'desc' => '(Potato donut, burnt caramelize, vanilla filling)', 'img' => 'menu/donat/creme_brulee.png'],
            ['name' => 'Marble Blue', 'price' => '15k', 'desc' => '(Potato donut, glaze white, blueberry filling)', 'img' => 'menu/donat/marble_blue.png'],
            ['name' => 'Choco Almond', 'price' => '15k', 'desc' => '(Potato donut, glaze white, blueberry filling)', 'img' => 'menu/donat/choco_almond.png'],
            ['name' => 'Strawberry Cheesecake', 'price' => '18k', 'desc' => '(Potato donut, glaze white, blueberry filling)', 'img' => 'menu/donat/strawberry_cheesecake.png'],
            ['name' => 'Choco Pistachio', 'price' => '35k', 'desc' => '(Pre order - Potato donut, chocolate kunafa, pistachio)', 'img' => 'menu/donat/choco_pistachio.png'],
        ];

        foreach ($doughnuts as $item) {
            Menu::create([
                'name'     => $item['name'],
                'category' => 'doughnut',
                'price'    => $item['price'],
                'desc'     => $item['desc'],
                'img'      => $item['img'],
            ]);
        }

        $drinks = [
            ['name' => 'Kopsu Sejahtera', 'price' => '25k', 'desc' => '(Double espresso, fresh milk, creme sauce)', 'img' => 'menu/minuman/kopsu_sejahtera.png'],
            ['name' => 'Kopsu Nera', 'price' => '23k', 'desc' => '(Single espresso, fresh milk, palm sugar)', 'img' => 'menu/minuman/kopsu_nera.png'],
            ['name' => 'Kopsu Karamel', 'price' => '25k', 'desc' => '(Single espresso, fresh milk, caramel sauce, caramel flavour)', 'img' => 'menu/minuman/kopsu_karamel.png'],
            ['name' => 'Kopsu Kokoa', 'price' => '25k', 'desc' => '(Single espresso, fresh milk, chocolate sauce, vanilla flavour)', 'img' => 'menu/minuman/kopsu_kokoa.png'],
            ['name' => 'Matcha Latte', 'price' => '31k', 'desc' => '(Fresh milk, whisked matcha)', 'img' => 'menu/minuman/matcha_latte.png'],
            ['name' => 'Usucha', 'price' => '27k', 'desc' => '(Water, whisked matcha)', 'img' => 'menu/minuman/usucha.png'],
            ['name' => 'Matcha Berry Pop', 'price' => '37k', 'desc' => '(Fresh milk, whisked matcha powder, strawberry jam)', 'img' => 'menu/minuman/matcha_berry_pop.png'],
            ['name' => 'Salted Strawberry', 'price' => '25k', 'desc' => '(Fresh milk, strawberry jam, salted caramel)', 'img' => 'menu/minuman/salted_strawberry.png'],
            ['name' => 'White O Crumb', 'price' => '27k', 'desc' => '(Fresh milk, oreo crumb, vanilla flavour)', 'img' => 'menu/minuman/white_o_crumb.png'],
            ['name' => 'Nutty Choco', 'price' => '27k', 'desc' => '(Fresh milk, chocolate sauce, hazelnut flavour)', 'img' => 'menu/minuman/nutty_choco.png'],
            ['name' => 'Sun Appears', 'price' => '27k', 'desc' => '(Orange juice, hibiscus tea, soda, mojito flavour)', 'img' => 'menu/minuman/sun_appears.png'],
            ['name' => 'Honey Berrycano', 'price' => '27k', 'desc' => '(Single espresso, strawberry jam, honey flavour)', 'img' => 'menu/minuman/honey_berrycano.png'],
            ['name' => 'Fushion Cocopresso', 'price' => '25k', 'desc' => '(Single espresso, coconut water)', 'img' => 'menu/minuman/fushion_cocopresso.png'],
            ['name' => 'Americano / Longblack', 'price' => '21k', 'desc' => '(Water, espresso)', 'img' => 'menu/minuman/americano.png'],
            ['name' => 'Cafe Latte', 'price' => '23k', 'desc' => '(Fresh milk, single espresso)', 'img' => 'menu/minuman/cafe_latte.png'],
            ['name' => 'Magic', 'price' => '29k', 'desc' => '(Fresh milk, double ristretto)', 'img' => 'menu/minuman/magic.png'],
            ['name' => 'Cappucino', 'price' => '23k', 'desc' => '(Fresh milk, single espresso, milk foam, choco powder)', 'img' => 'menu/minuman/cappucino.png'],
            ['name' => 'Aceh Gayo Wine', 'price' => '31k', 'desc' => '(Grape, citrus, sweet aroma of fermented fruit)', 'img' => 'menu/minuman/aceh_gayo_wine.png'],
            ['name' => 'Sidikalang', 'price' => '31k', 'desc' => '(Chocolate, spices, and nuts, not acidic)', 'img' => 'menu/minuman/sidikalang.png'],
            ['name' => 'Toraja Pulu Pulu', 'price' => '31k', 'desc' => '(Caramel, sweet spices, lime, balanced character)', 'img' => 'menu/minuman/toraja_pulu_pulu.png'],
            ['name' => 'Kopsu Sejahtera 1L', 'price' => '89k', 'desc' => '(1L of Kopsu Sejahtera)', 'img' => 'menu/minuman/kopsu_1L_botol.png'],
            ['name' => 'Mineral Water', 'price' => '10k', 'desc' => '(Water)', 'img' => 'menu/minuman/mineral_water.png'],
        ];

        foreach ($drinks as $item) {
            Menu::create([
                'name'     => $item['name'],
                'category' => 'drink',
                'price'    => $item['price'],
                'desc'     => $item['desc'],
                'img'      => $item['img'],
            ]);
        }
    }
}