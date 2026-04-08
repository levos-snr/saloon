<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\District;
use App\Models\User;
use App\Models\Login;
use App\Models\ServiceCategory;
use App\Models\ServiceSubcategory;
use App\Models\Brand;
use App\Models\ItemCategory;
use App\Models\Item;
use App\Models\Staff;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Kenyan counties (stored in tbl_district for compatibility)
        $districts = [
            'Mombasa', 'Kwale', 'Kilifi', 'Tana River', 'Lamu', 'Taita Taveta',
            'Garissa', 'Wajir', 'Mandera', 'Marsabit', 'Isiolo', 'Meru',
            'Tharaka-Nithi', 'Embu', 'Kitui', 'Machakos', 'Makueni', 'Nyandarua',
            'Nyeri', 'Kirinyaga', 'Murang\'a', 'Kiambu', 'Turkana', 'West Pokot',
            'Samburu', 'Trans Nzoia', 'Uasin Gishu', 'Elgeyo-Marakwet', 'Nandi',
            'Baringo', 'Laikipia', 'Nakuru', 'Narok', 'Kajiado', 'Kericho',
            'Bomet', 'Kakamega', 'Vihiga', 'Bungoma', 'Busia', 'Siaya', 'Kisumu',
            'Homa Bay', 'Migori', 'Kisii', 'Nyamira', 'Nairobi'
        ];

        foreach ($districts as $district) {
            District::firstOrCreate(['Dis_name' => $district]);
        }

        $nairobiId = District::where('Dis_name', 'Nairobi')->value('Dis_id');
        $kiambuId = District::where('Dis_name', 'Kiambu')->value('Dis_id');
        $nakuruId = District::where('Dis_name', 'Nakuru')->value('Dis_id');

        // Seed Admin User
        $admin = User::firstOrCreate(
            ['Email' => 'admin@salon.com'],
            [
                'F_name' => 'Admin',
                'L_name' => 'User',
                'Gender' => 'Male',
                'House_name' => 'Admin Building',
                'City' => 'Nairobi',
                'Dis_id' => $nairobiId,
                'Mobile' => '9999999999',
                'Image' => 'default.jpg',
                'Status' => 1,
            ]
        );

        Login::firstOrCreate(
            ['Username' => 'admin@salon.com'],
            [
                'Password' => Hash::make('admin123'),
                'Role_id' => 0, // Admin
                'Reg_id' => $admin->Reg_id,
                'Status' => 1,
            ]
        );

        // Seed Demo Customer
        $customer = User::firstOrCreate(
            ['Email' => 'customer@salon.com'],
            [
                'F_name' => 'Demo',
                'L_name' => 'Customer',
                'Gender' => 'Female',
                'House_name' => 'Customer Street',
                'City' => 'Kiambu Town',
                'Dis_id' => $kiambuId,
                'Mobile' => '8888888888',
                'Image' => 'default.jpg',
                'Status' => 1,
            ]
        );

        Login::firstOrCreate(
            ['Username' => 'customer@salon.com'],
            [
                'Password' => Hash::make('customer123'),
                'Role_id' => 1, // Customer
                'Reg_id' => $customer->Reg_id,
                'Status' => 1,
            ]
        );

        // Seed Demo Staff
        $staff_user = User::firstOrCreate(
            ['Email' => 'staff@salon.com'],
            [
                'F_name' => 'Demo',
                'L_name' => 'Staff',
                'Gender' => 'Female',
                'House_name' => 'Staff Building',
                'City' => 'Nakuru Town',
                'Dis_id' => $nakuruId,
                'Mobile' => '7777777777',
                'Image' => 'default.jpg',
                'Status' => 1,
            ]
        );

        Login::firstOrCreate(
            ['Username' => 'staff@salon.com'],
            [
                'Password' => Hash::make('staff123'),
                'Role_id' => 2, // Staff
                'Reg_id' => $staff_user->Reg_id,
                'Status' => 1,
            ]
        );

        // Seed Service Categories
        $serviceCategories = [
            'Hair Treatment',
            'Nail Treatments',
            'Bridal Treatments',
            'Body Spa treatments',
            'Face Treatments',
        ];

        foreach ($serviceCategories as $category) {
            ServiceCategory::firstOrCreate(
                ['Cat_name' => $category],
                ['Status' => 1]
            );
        }

        // Seed Service Subcategories
        $services = [
            ['name' => 'Hair Cut', 'cat_id' => 1, 'price' => 150],
            ['name' => 'Hair Coloring', 'cat_id' => 1, 'price' => 500],
            ['name' => 'Hair Straightening', 'cat_id' => 1, 'price' => 5000],
            ['name' => 'Manicure', 'cat_id' => 2, 'price' => 500],
            ['name' => 'Pedicure', 'cat_id' => 2, 'price' => 100],
            ['name' => 'Saree Draping', 'cat_id' => 3, 'price' => 1000],
            ['name' => 'Bridal Makeup', 'cat_id' => 3, 'price' => 5000],
            ['name' => 'Back Massage', 'cat_id' => 4, 'price' => 1000],
            ['name' => 'Body Massage', 'cat_id' => 4, 'price' => 1000],
            ['name' => 'Facial', 'cat_id' => 5, 'price' => 500],
        ];

        foreach ($services as $service) {
            ServiceSubcategory::firstOrCreate(
                ['ser_cat_name' => $service['name'], 'Cat_id' => $service['cat_id']],
                ['ser_cat_price' => $service['price'], 'status' => 1]
            );
        }

        // Seed Brands
        $brands = ['Loreal', 'Lakme', 'Dove', 'Pantene'];
        foreach ($brands as $brand) {
            Brand::firstOrCreate(
                ['Brand_name' => $brand],
                ['Status' => 1]
            );
        }

        // Seed Item Categories
        $itemCategories = [
            ['name' => 'Hair Kit', 'desc' => 'Hair care products'],
            ['name' => 'Nail Kit', 'desc' => 'Nail care products'],
            ['name' => 'Eye Kit', 'desc' => 'Eye makeup products'],
            ['name' => 'Face Kit', 'desc' => 'Facial care products'],
        ];

        foreach ($itemCategories as $category) {
            ItemCategory::firstOrCreate(
                ['Item_Cat_name' => $category['name']],
                ['Description' => $category['desc'], 'Status' => 1]
            );
        }

        // Seed Items
        $items = [
            ['name' => 'Shampoo', 'brand_id' => 4, 'cat_id' => 1, 'price' => 200, 'stock' => 50],
            ['name' => 'Conditioner', 'brand_id' => 1, 'cat_id' => 1, 'price' => 250, 'stock' => 40],
            ['name' => 'Hair Oil', 'brand_id' => 2, 'cat_id' => 1, 'price' => 150, 'stock' => 60],
            ['name' => 'Nail Polish', 'brand_id' => 2, 'cat_id' => 2, 'price' => 100, 'stock' => 30],
            ['name' => 'Face Wash', 'brand_id' => 3, 'cat_id' => 4, 'price' => 150, 'stock' => 50],
            ['name' => 'Moisturizer', 'brand_id' => 3, 'cat_id' => 4, 'price' => 300, 'stock' => 35],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(
                ['Item_name' => $item['name']],
                [
                    'Brand_id' => $item['brand_id'],
                    'Item_Cat_id' => $item['cat_id'],
                    'Item_price' => $item['price'],
                    'Item_stock' => $item['stock'],
                    'Item_image' => 'default.jpg',
                    'status' => 1,
                ]
            );
        }

        // Seed Staff Details
        Staff::firstOrCreate(
            ['Reg_id' => $staff_user->Reg_id],
            [
                'Cat_id' => 1,
                'Qualification' => 'Diploma',
                'University' => 'Beauty College',
                'Year_of_pass' => 2020,
                'Experience' => '3 years',
            ]
        );
    }
}
