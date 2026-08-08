<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::factory()->count(12)->create();

        Product::factory()->count(15)->create();

        Order::factory()
            ->count(25)
            ->recycle($customers)
            ->create();
    }
}
