<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\HistoryEntry;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceTeam;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $previous = auth()->user();

        try {
            foreach (['admin' => 'Admin User', 'test' => 'Test User'] as $login => $name) {
                DB::transaction(function () use ($login, $name) {
                    $user = User::firstOrCreate(
                        ['email' => $login.'@example.com'],
                        ['name' => $name, 'password' => 'password123']
                    );

                    auth()->setUser($user);
                    if (! Product::exists()) {
                        $this->seedStarterInventory();
                    }
                    $this->seedAdditionalInventory();
                });
            }
        } finally {
            if ($previous) {
                auth()->setUser($previous);
            } else {
                auth()->forgetUser();
            }
        }
    }

    private function seedStarterInventory(): void
    {
        $customers = [
            Customer::create([
                'name' => 'John Reyes',
                'email' => 'john.reyes@example.com',
                'phone' => '555-0101',
                'address' => '123 Market Street, Springfield',
            ]),
            Customer::create([
                'name' => 'Mila Santos',
                'email' => 'mila.santos@example.com',
                'phone' => '555-0144',
                'address' => '45 Pine Avenue, Riverdale',
            ]),
            Customer::create([
                'name' => 'Arun Patel',
                'email' => 'arun.patel@example.com',
                'phone' => '555-0177',
                'address' => '890 Hill Road, Lakeside',
            ]),
        ];

        $employees = [
            Employee::create([
                'first_name' => 'Alicia',
                'last_name' => 'Nguyen',
                'email' => 'alicia.nguyen@example.com',
                'phone' => '555-0201',
                'job_title' => 'Service Lead',
                'address' => '9 Sunset Blvd, Springfield',
                'hired_at' => now()->subYears(2),
                'is_active' => true,
            ]),
            Employee::create([
                'first_name' => 'Marco',
                'last_name' => 'Lee',
                'email' => 'marco.lee@example.com',
                'phone' => '555-0202',
                'job_title' => 'Technician',
                'address' => '12 Oak Lane, Springfield',
                'hired_at' => now()->subYears(1),
                'is_active' => true,
            ]),
            Employee::create([
                'first_name' => 'Diana',
                'last_name' => 'Brown',
                'email' => 'diana.brown@example.com',
                'phone' => '555-0203',
                'job_title' => 'Technician',
                'address' => '77 Cedar Road, Riverdale',
                'hired_at' => now()->subMonths(18),
                'is_active' => true,
            ]),
            Employee::create([
                'first_name' => 'Victor',
                'last_name' => 'Hernandez',
                'email' => 'victor.hernandez@example.com',
                'phone' => '555-0204',
                'job_title' => 'Support Specialist',
                'address' => '501 Maple Street, Lakeside',
                'hired_at' => now()->subMonths(10),
                'is_active' => true,
            ]),
        ];

        $teamNorth = ServiceTeam::create([
            'name' => 'North Team',
            'leader_employee_id' => $employees[0]->id,
        ]);

        $teamSouth = ServiceTeam::create([
            'name' => 'South Team',
            'leader_employee_id' => $employees[3]->id,
        ]);

        // Assign employees to teams
        $employees[0]->update(['service_team_id' => $teamNorth->id]);
        $employees[1]->update(['service_team_id' => $teamNorth->id]);
        $employees[2]->update(['service_team_id' => $teamSouth->id]);
        $employees[3]->update(['service_team_id' => $teamSouth->id]);

        $productsData = [
            [
                'name' => 'Smart TV 55"',
                'description' => '4K UHD smart television with HDR support.',
                'image_url' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=400&h=300&fit=crop',
                'quantity' => 12,
                'price' => 899.99,
            ],
            [
                'name' => 'Wireless Router X200',
                'description' => 'Dual-band Wi-Fi 6 router with mesh support.',
                'image_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=400&h=300&fit=crop',
                'quantity' => 40,
                'price' => 199.50,
            ],
            [
                'name' => 'Home Security Kit',
                'description' => 'Smart sensors and camera starter kit.',
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop',
                'quantity' => 25,
                'price' => 349.00,
            ],
        ];

        $products = [];
        foreach ($productsData as $productData) {
            $products[] = Product::updateOrCreate(
                ['name' => $productData['name']],
                $productData
            );
        }

        $orders = [
            Order::create([
                'order_number' => 'ORD-'.Str::upper(Str::random(6)),
                'customer_id' => $customers[0]->id,
                'status' => 'processing',
                'order_date' => now()->subDays(2),
                'order_by' => $customers[0]->name,
                'service_required' => true,
                'service_status' => 'assigned',
                'service_team_id' => $teamNorth->id,
                'handled_by_employee_id' => $employees[1]->id,
                'total_amount' => 899.99,
                'notes' => 'Schedule installation for weekend.',
            ]),
            Order::create([
                'order_number' => 'ORD-'.Str::upper(Str::random(6)),
                'customer_id' => $customers[1]->id,
                'status' => 'processing',
                'order_date' => now()->subDays(1),
                'order_by' => $customers[1]->name,
                'service_required' => true,
                'service_status' => 'on_field',
                'service_team_id' => $teamSouth->id,
                'handled_by_employee_id' => $employees[2]->id,
                'total_amount' => 199.50,
                'notes' => 'Router setup and basic configuration.',
            ]),
            Order::create([
                'order_number' => 'ORD-'.Str::upper(Str::random(6)),
                'customer_id' => $customers[2]->id,
                'status' => 'completed',
                'order_date' => now()->subDays(6),
                'order_by' => $customers[2]->name,
                'service_required' => false,
                'service_status' => 'not_required',
                'service_team_id' => null,
                'handled_by_employee_id' => $employees[3]->id,
                'total_amount' => 349.00,
                'notes' => 'Pickup order.',
            ]),
        ];

        $orders[0]->items()->createMany([
            [
                'product_id' => $products[0]->id,
                'quantity' => 1,
                'unit_price' => 899.99,
                'line_total' => 899.99,
            ],
            [
                'product_id' => $products[1]->id,
                'quantity' => 1,
                'unit_price' => 199.50,
                'line_total' => 199.50,
            ],
        ]);

        $orders[1]->items()->createMany([
            [
                'product_id' => $products[1]->id,
                'quantity' => 1,
                'unit_price' => 199.50,
                'line_total' => 199.50,
            ],
        ]);

        $orders[2]->items()->createMany([
            [
                'product_id' => $products[2]->id,
                'quantity' => 1,
                'unit_price' => 349.00,
                'line_total' => 349.00,
            ],
        ]);

        HistoryEntry::create([
            'order_id' => $orders[2]->id,
            'customer_id' => $customers[2]->id,
            'service_team_id' => null,
            'handled_by_employee_id' => $employees[3]->id,
            'service_date' => now()->subDays(5),
            'address' => $customers[2]->address,
            'customer_name' => $customers[2]->name,
            'order_number' => $orders[2]->order_number,
            'notes' => 'Order completed without service team.',
        ]);

        HistoryEntry::create([
            'order_id' => $orders[0]->id,
            'customer_id' => $customers[0]->id,
            'service_team_id' => $teamNorth->id,
            'handled_by_employee_id' => $employees[1]->id,
            'service_date' => now()->subDays(1),
            'address' => $customers[0]->address,
            'customer_name' => $customers[0]->name,
            'order_number' => $orders[0]->order_number,
            'notes' => 'Installation scheduled.',
        ]);
    }

    private function seedAdditionalInventory(): void
    {
        $catalog = [
            ['Bluetooth Speaker', 59.90, 18],
            ['USB-C Dock', 119.00, 24],
            ['Wireless Keyboard', 45.50, 30],
            ['Studio Headphones', 149.00, 12],
            ['LED Desk Lamp', 34.95, 16],
            ['Portable SSD 1TB', 99.00, 8],
            ['HD Webcam', 69.00, 15],
            ['Wireless Mouse', 24.50, 42],
            ['27-inch Monitor', 269.00, 9],
            ['Laptop Stand', 39.99, 28],
            ['Power Bank', 49.00, 36],
            ['Smart Plug', 19.99, 52],
        ];
        $customers = ['Sofia Lim', 'Ethan Ross', 'Noah Tan', 'Maya Lin', 'Ari Kim', 'Ava Wells', 'Finn Lee', 'Kai Reed', 'Iris Chan'];

        foreach ($catalog as $index => [$name, $price, $quantity]) {
            $product = Product::firstOrCreate(['name' => $name], compact('price', 'quantity'));
            if (! isset($customers[$index])) {
                continue;
            }

            $customer = Customer::firstOrCreate(
                ['email' => Str::slug($customers[$index], '.').'@example.com'],
                [
                    'name' => $customers[$index],
                    'phone' => '555-012'.$index,
                    'address' => (10 + $index).' Lake Road, Springfield',
                ]
            );
            $date = today()->subDays(3 * $index + 2);
            $order = Order::firstOrCreate(['order_number' => sprintf('DEMO-%03d', $index + 1)], [
                'customer_id' => $customer->id,
                'order_date' => $date,
                'order_by' => $customer->name,
                'status' => 'completed',
                'total_amount' => $product->price,
            ]);

            if (! $order->wasRecentlyCreated) {
                continue;
            }

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => $product->price,
                'line_total' => $product->price,
            ]);
            HistoryEntry::create([
                'order_id' => $order->id,
                'customer_id' => $customer->id,
                'service_date' => $date,
                'address' => $customer->address,
                'customer_name' => $customer->name,
                'order_number' => $order->order_number,
                'notes' => $name.' delivered.',
            ]);
        }
    }
}
