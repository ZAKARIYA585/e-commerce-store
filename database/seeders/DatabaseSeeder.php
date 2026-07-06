<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\FeatureFlag;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            ['name' => 'Super Admin', 'role' => 'super_admin', 'is_active' => true, 'email_verified_at' => now(), 'password' => Hash::make('123456')]
        );
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Store Admin', 'role' => 'admin', 'is_active' => true, 'email_verified_at' => now(), 'password' => Hash::make('123456')]
        );
        $customer = User::updateOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Retail Customer', 'role' => 'customer', 'is_active' => true, 'email_verified_at' => now(), 'password' => Hash::make('123456')]
        );

        $this->seedFeatures();
        $this->seedSettings();

        $categories = collect(['Groceries', 'Personal Care', 'Home Essentials', 'Beverages', 'Snacks'])
            ->mapWithKeys(fn (string $name) => [$name => Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'status' => true, 'meta_title' => $name, 'meta_description' => "Shop {$name} at Vintage General Store."]
            )]);

        $brands = collect(['Heritage Pantry', 'Old Mill Goods', 'Brass Label', 'Daily Basket'])
            ->mapWithKeys(fn (string $name) => [$name => Brand::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'status' => true]
            )]);

        $products = [
            ['Basmati Rice 5kg', 'Groceries', 'Heritage Pantry', 620, 575, 25, true, true],
            ['Cold Pressed Groundnut Oil 1L', 'Groceries', 'Old Mill Goods', 240, null, 30, true, false],
            ['Handmade Herbal Soap', 'Personal Care', 'Brass Label', 95, 79, 80, false, true],
            ['Laundry Detergent 2kg', 'Home Essentials', 'Daily Basket', 310, 295, 18, true, false],
            ['Masala Chai Blend 500g', 'Beverages', 'Heritage Pantry', 180, 150, 40, true, true],
            ['Roasted Peanut Chikki', 'Snacks', 'Old Mill Goods', 120, null, 55, false, true],
        ];

        foreach ($products as [$name, $category, $brand, $price, $discount, $stock, $featured, $trending]) {
            Product::updateOrCreate(
                ['sku' => Str::upper(Str::slug($name, '-'))],
                [
                    'category_id' => $categories[$category]->id,
                    'brand_id' => $brands[$brand]->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'barcode' => 'VG'.random_int(100000, 999999),
                    'price' => $price,
                    'discount_price' => $discount,
                    'stock' => $stock,
                    'low_stock_threshold' => 5,
                    'sold_quantity' => random_int(2, 25),
                    'weight' => 1,
                    'short_description' => "Premium {$name} for everyday retail needs.",
                    'description' => "{$name} is sourced for consistent quality, packed for freshness, and priced for daily household shopping.",
                    'status' => true,
                    'featured' => $featured,
                    'trending' => $trending,
                    'meta_title' => $name,
                    'meta_description' => "Buy {$name} online from Vintage General Store.",
                    'open_graph' => ['title' => $name],
                ]
            );
        }

        Coupon::updateOrCreate(
            ['code' => 'WELCOME10'],
            ['type' => 'percentage', 'value' => 10, 'minimum_order_amount' => 500, 'usage_limit' => 100, 'used_count' => 0, 'expires_at' => now()->addMonths(6), 'status' => true]
        );

        $product = Product::first();
        $order = Order::updateOrCreate(
            ['order_number' => 'ORD-SEED-1001'],
            [
                'user_id' => $customer->id,
                'status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'subtotal' => $product->effectivePrice(),
                'tax_total' => round($product->effectivePrice() * 0.05, 2),
                'shipping_total' => 50,
                'grand_total' => round($product->effectivePrice() * 1.05 + 50, 2),
                'billing_address' => $this->address(),
                'shipping_address' => $this->address(),
                'delivered_at' => now()->subDays(2),
            ]
        );
        $order->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['product_name' => $product->name, 'sku' => $product->sku, 'quantity' => 1, 'unit_price' => $product->effectivePrice(), 'line_total' => $product->effectivePrice()]
        );
        Payment::updateOrCreate(['order_id' => $order->id], ['provider' => 'cod', 'status' => 'captured', 'amount' => $order->grand_total, 'paid_at' => now()->subDays(2)]);
        Review::updateOrCreate(['user_id' => $customer->id, 'product_id' => $product->id, 'order_id' => $order->id], ['rating' => 5, 'comment' => 'Reliable quality and quick delivery.', 'approved' => true]);

        $superAdmin->notifications()->delete();
    }

    private function seedFeatures(): void
    {
        $features = [
            'authentication' => ['registration', 'login', 'remember_me', 'forgot_password', 'reset_password', 'email_verification', 'change_password', 'profile_update', 'social_login'],
            'customer' => ['wishlist', 'cart', 'guest_checkout', 'reviews', 'ratings', 'newsletter', 'contact_form', 'search', 'product_compare'],
            'store' => ['coupons', 'discounts', 'featured_products', 'trending_products', 'best_sellers', 'related_products', 'inventory', 'low_stock_alerts', 'out_of_stock_products'],
            'orders' => ['checkout', 'cash_on_delivery', 'razorpay', 'stripe', 'invoice_pdf', 'order_tracking', 'order_cancellation', 'order_return_request'],
            'admin' => ['reports', 'dashboard_charts', 'notifications', 'excel_export', 'pdf_export', 'activity_logs'],
            'seo' => ['seo', 'seo_meta_tags', 'slug_generation', 'maintenance_mode'],
        ];

        foreach ($features as $group => $keys) {
            foreach ($keys as $key) {
                FeatureFlag::updateOrCreate(
                    ['key' => $key],
                    ['name' => Str::headline($key), 'group' => $group, 'enabled' => ! in_array($key, ['social_login', 'product_compare', 'razorpay', 'stripe', 'order_return_request'], true)]
                );
            }
        }
    }

    private function seedSettings(): void
    {
        foreach ([
            'store_name' => 'Vintage General Store',
            'email' => 'care@vintagegeneralstore.local',
            'phone' => '+91 98765 43210',
            'address' => '12 Market Road, Ahmedabad, Gujarat',
            'gst_number' => '24ABCDE1234F1Z5',
            'currency' => 'INR',
            'tax_percentage' => 5,
            'shipping_charges' => 50,
            'seo_title' => 'Vintage General Store',
            'seo_description' => 'Premium everyday retail essentials with a vintage shopping experience.',
            'maintenance_mode' => false,
            'maintenance_message' => 'We are improving the store experience. Please check back shortly.',
            'theme_primary' => '#6f4528',
            'footer_about' => 'A warm retail general store for groceries, home essentials, beverages, snacks, and everyday household needs.',
            'copyright_text' => 'All rights reserved.',
            'hero_kicker' => 'Retail General Store',
            'hero_title' => 'Daily essentials with old-world care.',
            'hero_subtitle' => 'Groceries, home goods, snacks, and personal care products curated for reliable household shopping.',
            'hero_button_text' => 'Shop Now',
            'hero_button_url' => '/products',
            'advertisement_enabled' => true,
            'advertisement_text' => 'Free delivery on orders above ₹999. Fresh deals every week.',
            'advertisement_button_text' => 'Shop Deals',
            'advertisement_button_url' => '/products?sort=latest',
        ] as $key => $value) {
            Setting::setValue($key, $value, 'store', is_bool($value) ? 'boolean' : 'string');
        }

        Setting::setValue('social_links', [
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'whatsapp' => 'https://wa.me/919999999999',
            'youtube' => 'https://youtube.com',
        ], 'store', 'array');
    }

    private function address(): array
    {
        return [
            'name' => 'Retail Customer',
            'email' => 'customer@example.com',
            'mobile' => '+91 98765 43210',
            'address_line' => '18 Heritage Street',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'pincode' => '380001',
        ];
    }
}
