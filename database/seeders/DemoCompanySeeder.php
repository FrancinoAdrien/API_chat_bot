<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Department;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoCompanySeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@novacorp.test'],
            ['name' => 'Admin NovaCorp', 'password' => Hash::make('DemoPass123!')],
        );

        foreach ([
            ['name' => 'Direction', 'description' => 'Pilotage et stratégie de NovaCorp.', 'location' => 'Paris'],
            ['name' => 'Informatique', 'description' => 'Infrastructure et développement logiciel.', 'location' => 'Lyon'],
            ['name' => 'Ventes', 'description' => 'Relations commerciales et service client.', 'location' => 'Marseille'],
        ] as $department) {
            Department::updateOrCreate(['name' => $department['name']], $department);
        }

        foreach ([
            ['sku' => 'NC-LAP-001', 'name' => 'NovaBook Pro 14', 'description' => 'Ordinateur portable professionnel, 16 Go RAM.', 'category' => 'Informatique', 'price' => 1299.90, 'stock' => 24, 'status' => 'active'],
            ['sku' => 'NC-MON-002', 'name' => 'Écran NovaView 27', 'description' => 'Écran IPS 27 pouces, résolution QHD.', 'category' => 'Périphériques', 'price' => 349.50, 'stock' => 38, 'status' => 'active'],
            ['sku' => 'NC-PHO-003', 'name' => 'NovaPhone X', 'description' => 'Smartphone professionnel avec 256 Go de stockage.', 'category' => 'Téléphonie', 'price' => 899.00, 'stock' => 16, 'status' => 'active'],
            ['sku' => 'NC-DOCK-004', 'name' => 'Station NovaDock', 'description' => 'Station d’accueil USB-C avec double sortie vidéo.', 'category' => 'Accessoires', 'price' => 189.00, 'stock' => 52, 'status' => 'active'],
        ] as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }

        foreach ([
            ['company_name' => 'Atelier du Canal', 'contact_name' => 'Camille Martin', 'email' => 'camille@atelier-canal.test', 'phone' => '+33 1 40 00 10 10', 'city' => 'Paris'],
            ['company_name' => 'Groupe Montclair', 'contact_name' => 'Noah Bernard', 'email' => 'noah@montclair.test', 'phone' => '+33 4 72 00 20 20', 'city' => 'Lyon'],
            ['company_name' => 'Studio Azur', 'contact_name' => 'Inès Petit', 'email' => 'ines@studio-azur.test', 'phone' => '+33 4 91 00 30 30', 'city' => 'Marseille'],
        ] as $customer) {
            Customer::updateOrCreate(['email' => $customer['email']], $customer);
        }

        $products = Product::all()->keyBy('sku');
        $customers = Customer::all()->keyBy('email');

        foreach ([
            [
                'order_number' => 'NC-2026-001',
                'customer_email' => 'camille@atelier-canal.test',
                'status' => 'paid',
                'total' => 1677.90,
                'ordered_at' => '2026-11-18',
                'items' => [['NC-LAP-001', 1], ['NC-DOCK-004', 2]],
            ],
            [
                'order_number' => 'NC-2026-002',
                'customer_email' => 'noah@montclair.test',
                'status' => 'shipped',
                'total' => 1947.50,
                'ordered_at' => '2026-11-24',
                'items' => [['NC-MON-002', 3], ['NC-PHO-003', 1]],
            ],
            [
                'order_number' => 'NC-2026-003',
                'customer_email' => 'ines@studio-azur.test',
                'status' => 'processing',
                'total' => 1649.40,
                'ordered_at' => '2026-12-01',
                'items' => [['NC-LAP-001', 1], ['NC-MON-002', 1]],
            ],
        ] as $orderData) {
            $order = Order::updateOrCreate(
                ['order_number' => $orderData['order_number']],
                [
                    'customer_id' => $customers[$orderData['customer_email']]->id,
                    'status' => $orderData['status'],
                    'total' => $orderData['total'],
                    'ordered_at' => $orderData['ordered_at'],
                ],
            );

            $order->items()->delete();
            $order->items()->createMany(array_map(
                fn (array $item) => [
                    'product_id' => $products[$item[0]]->id,
                    'quantity' => $item[1],
                    'unit_price' => $products[$item[0]]->price,
                ],
                $orderData['items'],
            ));
        }
    }
}
