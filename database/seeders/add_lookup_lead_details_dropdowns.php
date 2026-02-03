<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class add_lookup_lead_details_dropdowns extends Seeder

{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       DB::table('lookups')->insert([
            [              
                'shortname' => 'INDUSTRY_TYPE',
                'longname' => 'INDUSTRY_TYPE',
                'seq' => 20,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'industry_type'
            ],
            [              
                'shortname' => 'SERVICE_TYPE',
                'longname' => 'SERVICE_TYPE',
                'seq' => 21,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'service_type'
            ],
            [              
                'shortname' => 'CURRENCY',
                'longname' => 'CURRENCY',
                'seq' => 22,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'currency01'
            ],
        
        ]);

        $parent_industry = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'INDUSTRY_TYPE')
        ->value('id');
        $parent_service = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'SERVICE_TYPE')
        ->value('id');
        $parent_currency = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'CURRENCY')->where('slug', '=', 'currency01')
        ->value('id');


    DB::table('lookups')->insert([
        [
            'shortname' => 'Information Technology',
            'longname' => 'Information Technology',
            'seq' => 1,
            'parent_id' => $parent_industry,
            'icon' => '',
            'slug' => 'Information_Technology',
        ],
        [
            'shortname' => 'Tourism',
            'longname' => 'Tourism',
            'seq' => 2,
            'parent_id' => $parent_industry,
            'icon' => '',
            'slug' => 'Tourism',
        ],
        [
            'shortname' => 'Transportation',
            'longname' => 'Transportation',
            'seq' => 3,
            'parent_id' => $parent_industry,
            'icon' => '',
            'slug' => 'Transportation',
        ],


        [
            'shortname' => 'Oracle',
            'longname' => 'Oracle',
            'seq' => 1,
            'parent_id' => $parent_service,
            'icon' => '',
            'slug' => 'Oracle02',
        ],
        [
            'shortname' => 'Mobile development',
            'longname' => 'Mobile development',
            'seq' => 2,
            'parent_id' => $parent_service,
            'icon' => '',
            'slug' => 'Mobile_development',
        ],
        [
            'shortname' => 'Web development',
            'longname' => 'Web development',
            'seq' => 3,
            'parent_id' => $parent_service,
            'icon' => '',
            'slug' => 'web_development',
        ],
        [
            'shortname' => 'Wordpress',
            'longname' => 'Wordpress',
            'seq' => 4,
            'parent_id' => $parent_service,
            'icon' => '',
            'slug' => 'Wordpress',
        ],
            

        [
            'shortname' => 'INR',
            'longname' => 'Indian Rupees',
            'seq' => 1,
            'parent_id' => $parent_currency,
            'icon' => '',
            'slug' => 'indian_ruppees',
        ],
        [
            'shortname' => 'USD',
            'longname' => 'United States Dollar',
            'seq' => 2,
            'parent_id' => $parent_currency,
            'icon' => '',
            'slug' => 'United_States_Dollar
            ',
        ],
        [
            'shortname' => 'EURO',
            'longname' => 'EURO',
            'seq' => 3,
            'parent_id' => $parent_currency,
            'icon' => '',
            'slug' => 'EURO',
        ],
        [
            'shortname' => 'AED',
            'longname' => 'United Arab Emirates Dirham',
            'seq' => 3,
            'parent_id' => $parent_currency,
            'icon' => '',
            'slug' => 'United_Arab_Emirates_Dirham',
        ],
    ]);
    }
}
