<?php

// database/seeders/PackageSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    public function run()
    {
        DB::table('packages')->insert([
            ['name' => 'Starter Pack', 'price' => 2000, 'image' => 'https://blog.autochek.africa/wp-content/uploads/2019/06/Luxury-Cars-in-Nigeria-1.jpg'],
            ['name' => 'Silver Pack', 'price' => 5000, 'image' => 'https://verk.store/eng_pl_Wireless-gamepad-pad-for-android-ios-phones-2987_1.jpg'],
            ['name' => 'Gold Pack', 'price' => 10000, 'image' => 'https://verk.store/eng_pl_Wireless-gamepad-pad-for-android-ios-phones-2987_1.jpg'],
            ['name' => 'Diamond Pack', 'price' => 15000, 'image' => 'https://m.media-amazon.com/images/I/519VctN3LhL._SL500_.jpg'],
            ['name' => 'Platinum Pack', 'price' => 20000, 'image' => 'https://ng.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/35/5180893/1.jpg?5705'],
            ['name' => 'Elite Pack', 'price' => 25000, 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbSWn0CqOnkR9Bz-xfl9aMRBcTnsO0gBE0iQ&s'],
            ['name' => 'VIP Pack', 'price' => 50000, 'image' => 'https://shashinki.com/shop/getimage/products/so-ps4.jpg'],
        ]);
    }
}
