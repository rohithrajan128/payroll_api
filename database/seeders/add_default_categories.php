<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_default_categories extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cat_id = DB::table('categories')->insertGetId([
            'shortname' => 'Dining',
            'longname' => 'Dining',
            'icon_name' => 'local-dining',
            'slug' => 'dining',

        ]);

        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Travel',
            'longname' => 'Travel',
            'icon_name' => 'directions-bus',
            'slug' => 'travel',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Telephone',
            'longname' => 'Telephone',
            'icon_name' => 'phone',
            'slug' => 'telephone',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Others',
            'longname' => 'Others',
            'icon_name' => 'miscellaneous-services',
            'slug' => 'others',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Emi',
            'longname' => 'Emi',
            'icon_name' => 'calculate',
            'slug' => 'emi',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Fuel',
            'longname' => 'Fuel',
            'icon_name' => 'local-gas-station',
            'slug' => 'fuel',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Groceries',
            'longname' => 'Groceries',
            'icon_name' => 'shopping-cart',
            'slug' => 'groceries',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Loans',
            'longname' => 'Loans',
            'icon_name' => 'calendar-month',
            'slug' => 'loans',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Health',
            'longname' => 'Health',
            'icon_name' => 'health-and-safety',
            'slug' => 'health',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Shopping',
            'longname' => 'Shopping',
            'icon_name' => 'shopping-bag',
            'slug' => 'shopping',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'House rent',
            'longname' => 'House rent',
            'icon_name' => 'add-home',
            'slug' => 'house-rent',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Office',
            'longname' => 'Office',
            'icon_name' => 'business',
            'slug' => 'officet',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Gadgets',
            'longname' => 'Gadgets',
            'icon_name' => 'gamepad',
            'slug' => 'gadgets',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Bills',
            'longname' => 'Bills',
            'icon_name' => 'margin',
            'slug' => 'bills',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Entertainment',
            'longname' => 'Entertainment',
            'icon_name' => 'emergency-recording',
            'slug' => 'entertainment',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);
        $cat_id = DB::table('categories')->insertGetId([

            'shortname' => 'Education',
            'longname' => 'Education',
            'icon_name' => 'school',
            'slug' => 'education',

        ]);
        DB::table('catgories_view_employee')->insert([

            'categories_id' => $cat_id,

        ]);

    }
}
