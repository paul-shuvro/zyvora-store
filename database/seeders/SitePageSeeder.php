<?php

namespace Database\Seeders;

use App\Models\SitePage;
use Illuminate\Database\Seeder;

class SitePageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $index => $page) {
            SitePage::query()->updateOrCreate([
                'slug' => $page['slug'],
            ], [
                'title' => $page['title'],
                'description' => $page['description'],
                'heading' => $page['heading'],
                'intro' => $page['intro'],
                'sections' => $page['sections'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function pages(): array
    {
        return [
            [
                'slug' => 'about',
                'title' => 'About Zyvora',
                'description' => 'Learn how Zyvora curates premium fashion, electronics, beauty, sport, home, and lifestyle products for modern shoppers.',
                'heading' => 'Built For Premium Everyday Shopping',
                'intro' => 'Zyvora brings polished product discovery, secure checkout, and dependable customer care into one modern shopping experience.',
                'sections' => [
                    ['Curated catalog', 'Every collection is organized for fast browsing, clear product details, and confident buying decisions.'],
                    ['Customer-first service', 'Accounts, saved addresses, wishlists, notifications, and order tracking help repeat shoppers move quickly.'],
                    ['Operational discipline', 'Admin tools support stock, products, homepage content, orders, payments, and customer experience workflows.'],
                ],
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Zyvora',
                'description' => 'Contact Zyvora for order help, product questions, delivery support, or business inquiries.',
                'heading' => 'We Are Here To Help',
                'intro' => 'Reach Zyvora support for order updates, product guidance, payment questions, or delivery assistance.',
                'sections' => [
                    ['Email', 'sudiptapaulshuvro12@gmail.com'],
                    ['Phone', '01617-886208'],
                    ['Address', '123 Shopping Street, Dhaka, Bangladesh'],
                ],
            ],
            [
                'slug' => 'faq',
                'title' => 'FAQ',
                'description' => 'Answers to common Zyvora questions about shopping, payments, delivery, returns, accounts, and orders.',
                'heading' => 'Frequently Asked Questions',
                'intro' => 'Quick answers for the most common Zyvora shopping questions.',
                'sections' => [
                    ['How do I place an order?', 'Add products to cart, sign in, complete checkout details, then choose Cash on Delivery or online payment if available.'],
                    ['Can I save products for later?', 'Yes. Signed-in customers can use the wishlist and move available products to cart later.'],
                    ['How do I track my order?', 'Your customer dashboard and order page show current status, payment status, and purchased products.'],
                    ['Can I cancel an order?', 'Pending or processing orders can request cancellation from the order details page for admin review.'],
                ],
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'description' => 'Zyvora privacy policy for customer data, orders, addresses, payments, account activity, and newsletter subscriptions.',
                'heading' => 'Privacy Policy',
                'intro' => 'Zyvora collects only the information needed to operate accounts, orders, delivery, support, and communication.',
                'sections' => [
                    ['Information we collect', 'Account details, order details, addresses, contact information, wishlist activity, reviews, notifications, and newsletter email addresses.'],
                    ['How we use it', 'We use data to process orders, support customers, secure accounts, improve store operations, and send requested updates.'],
                    ['Payment data', 'Online payment verification is handled through SSLCommerz. Zyvora stores transaction status and gateway references, not full card details.'],
                    ['Your choices', 'You can update profile details, remove profile pictures, manage addresses, and unsubscribe from marketing contact when requested.'],
                ],
            ],
            [
                'slug' => 'terms',
                'title' => 'Terms And Conditions',
                'description' => 'Zyvora terms covering orders, accounts, product availability, pricing, payments, cancellations, and customer responsibilities.',
                'heading' => 'Terms And Conditions',
                'intro' => 'By using Zyvora, customers agree to use the store responsibly and provide accurate order and account information.',
                'sections' => [
                    ['Orders', 'Orders depend on product availability, stock validation, customer details, and successful payment where applicable.'],
                    ['Pricing', 'Prices, promotions, and availability can change. Confirm final totals during checkout before placing an order.'],
                    ['Accounts', 'Customers are responsible for protecting login details and keeping profile and delivery information accurate.'],
                    ['Store changes', 'Zyvora may update products, policies, and services to improve reliability and customer experience.'],
                ],
            ],
            [
                'slug' => 'shipping',
                'title' => 'Shipping Policy',
                'description' => 'Zyvora shipping policy for delivery information, order processing, shipping charges, and delivery support.',
                'heading' => 'Shipping Policy',
                'intro' => 'Zyvora prepares orders after checkout and contacts customers when needed for smooth delivery.',
                'sections' => [
                    ['Delivery details', 'Customers should provide accurate name, phone, address, city, and postal code during checkout.'],
                    ['Shipping cost', 'Current checkout rules apply free shipping for orders of $100 or more and a $10 charge below that amount.'],
                    ['Processing', 'Order status moves from pending to processing, shipped, delivered, or cancelled as fulfilment progresses.'],
                    ['Support', 'Contact Zyvora if delivery details need clarification after placing an order.'],
                ],
            ],
            [
                'slug' => 'returns',
                'title' => 'Return Policy',
                'description' => 'Zyvora return policy for cancellation requests, delivery issues, product concerns, and customer support.',
                'heading' => 'Return Policy',
                'intro' => 'Zyvora reviews order issues carefully and helps customers resolve product or delivery concerns.',
                'sections' => [
                    ['Before shipping', 'Eligible pending or processing orders can submit a cancellation request from the order page.'],
                    ['After delivery', 'Contact support with order number, product details, and issue description for review.'],
                    ['Product condition', 'Return support may depend on product type, condition, usage, and available proof of issue.'],
                    ['Verified reviews', 'Delivered-order customers can leave verified product reviews from the product page.'],
                ],
            ],
        ];
    }
}
