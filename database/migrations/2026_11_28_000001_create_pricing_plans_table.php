<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_type', 30);
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('view_limit')->nullable();
            $table->string('icon', 100)->default('las la-home');
            $table->longText('features');
            $table->string('button_label', 100)->default('Contact us');
            $table->string('button_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $now = now();
        $plans = [
            [
                'plan_type' => 'Silver',
                'price' => 35.99,
                'view_limit' => 20,
                'icon' => 'las la-home',
                'button_label' => 'Book Tour',
                'button_url' => 'https://realestate.com/tour',
                'features' => [
                    ['text' => 'All Operating Supported', 'included' => true],
                    ['text' => 'Guided Tour', 'included' => true],
                    ['text' => 'Free Consultation', 'included' => true],
                    ['text' => '24/7 Full support', 'included' => false],
                    ['text' => 'Property Discounts', 'included' => false],
                    ['text' => 'Parking Space', 'included' => false],
                ],
            ],
            [
                'plan_type' => 'Gold',
                'price' => 99.99,
                'view_limit' => 50,
                'icon' => 'las la-building',
                'button_label' => 'Get Full Access',
                'button_url' => 'https://realestate.com/full-access',
                'features' => [
                    ['text' => 'All Operating Supported', 'included' => true],
                    ['text' => 'Full Property View', 'included' => true],
                    ['text' => 'Expert Consultation', 'included' => true],
                    ['text' => '24/7 Full support', 'included' => false],
                    ['text' => 'Free Property Evaluation', 'included' => true],
                    ['text' => 'Limited Availability', 'included' => false],
                ],
            ],
            [
                'plan_type' => 'Platinum',
                'price' => 199.99,
                'view_limit' => 30,
                'icon' => 'las la-city',
                'button_label' => 'Explore Luxury',
                'button_url' => 'https://realestate.com/luxury',
                'features' => [
                    ['text' => 'All Operating Supported', 'included' => true],
                    ['text' => '360° Property Tour', 'included' => true],
                    ['text' => 'VIP Access', 'included' => true],
                    ['text' => 'Exclusive Deals', 'included' => true],
                    ['text' => '24/7 Full support', 'included' => false],
                    ['text' => 'Free Home Staging', 'included' => true],
                    ['text' => 'Limited Time Offer', 'included' => false],
                ],
            ],
            [
                'plan_type' => 'Silver',
                'price' => 35.99,
                'view_limit' => 20,
                'icon' => 'las la-home',
                'button_label' => 'Book Tour',
                'button_url' => 'https://realestate.com/tour',
                'features' => [
                    ['text' => 'All Operating Supported', 'included' => true],
                    ['text' => 'Guided Tour', 'included' => true],
                    ['text' => 'Free Consultation', 'included' => true],
                    ['text' => '24/7 Full support', 'included' => false],
                    ['text' => 'Property Discounts', 'included' => false],
                    ['text' => 'Parking Space', 'included' => false],
                ],
            ],
            [
                'plan_type' => 'Gold',
                'price' => 99.99,
                'view_limit' => 50,
                'icon' => 'las la-building',
                'button_label' => 'Get Full Access',
                'button_url' => 'https://realestate.com/full-access',
                'features' => [
                    ['text' => 'All Operating Supported', 'included' => true],
                    ['text' => 'Full Property View', 'included' => true],
                    ['text' => 'Expert Consultation', 'included' => true],
                    ['text' => '24/7 Full support', 'included' => false],
                    ['text' => 'Free Property Evaluation', 'included' => true],
                    ['text' => 'Limited Availability', 'included' => false],
                ],
            ],
            [
                'plan_type' => 'Platinum',
                'price' => 199.99,
                'view_limit' => 30,
                'icon' => 'las la-city',
                'button_label' => 'Explore Luxury',
                'button_url' => 'https://realestate.com/luxury',
                'features' => [
                    ['text' => 'All Operating Supported', 'included' => true],
                    ['text' => '360° Property Tour', 'included' => true],
                    ['text' => 'VIP Access', 'included' => true],
                    ['text' => 'Exclusive Deals', 'included' => true],
                    ['text' => '24/7 Full support', 'included' => false],
                    ['text' => 'Free Home Staging', 'included' => true],
                    ['text' => 'Limited Time Offer', 'included' => false],
                ],
            ],
        ];

        foreach ($plans as $position => $plan) {
            DB::table('pricing_plans')->insert([
                'plan_type' => $plan['plan_type'],
                'price' => $plan['price'],
                'view_limit' => $plan['view_limit'],
                'icon' => $plan['icon'],
                'features' => json_encode($plan['features'], JSON_THROW_ON_ERROR),
                'button_label' => $plan['button_label'],
                'button_url' => $plan['button_url'],
                'sort_order' => $position + 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
