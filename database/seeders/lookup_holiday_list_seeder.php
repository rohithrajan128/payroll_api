<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class lookup_holiday_list_seeder extends Seeder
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
                'shortname' => 'HOLIDAYS',
                'longname' => 'HOLIDAYS',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'holidays'
            ],]);

              $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'HOLIDAYS')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);
   

      DB::table('lookups')->insert([
        [
            'shortname' => 'New Year Day',
            'longname' => 'New Year Day',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'newyearday',
        ],
         [
            'shortname' => 'Makara Sankranthi',
            'longname' => 'Makara Sankranthi/Pongal',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'makara sankranthi',
        ],
        [
            'shortname' => 'Republic day',
            'longname' => 'Republic day',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'republicday',
        ],

        [
            'shortname' => 'Maha Shivaratri',
            'longname' => 'Maha Shivaratri',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'mahashivaratri',
        ],
        [
            'shortname' => 'Ugadi',
            'longname' => 'Ugadi/Gudi Padwa',
            'seq' => 5,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Ugadi',
        ],
        [
            'shortname' => 'Good Friday',
            'longname' => 'Good Friday',
            'seq' => 6,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'goodfriday',
        ],
        [
            'shortname' => 'Ambedkar Jayanthi',
            'longname' => 'Ambedkar Jayanthi',
            'seq' => 7,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'ambedkarjayanthi',
        ],
        [
            'shortname' => 'Eid-al-Fitr',
            'longname' => 'Eid-al-Fitr',
            'seq' => 8,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'eidalfitr',
        ],
        
        [
            'shortname' => 'Labour day',
            'longname' => 'Labour day',
            'seq' => 9,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'labourday',
        ],
        [
            'shortname' => 'Independence day',
            'longname' => 'Independence day',
            'seq' => 10,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'independenceday',
        ],
        [
            'shortname' => 'Eid al-Adha',
            'longname' => 'Eid al-Adha/Bakrid',
            'seq' => 11,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'bakrid/eidaladha',
        ],
        [
            'shortname' => 'Ganesha Chaturthi',
            'longname' => 'Ganesha Chaturthi',
            'seq' => 12,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'ganeshachaturthi',
        ],
        [
            'shortname' => 'Mahalaya Amavasya',
            'longname' => 'Mahalaya Amavasya',
            'seq' => 13,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'mahalayaAmavasya',
        ],
        [
            'shortname' => 'Gandhi Jayanthi',
            'longname' => 'Gandhi Jayanthi',
            'seq' => 14,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'gandhijayanthi',
        ],
        [
            'shortname' => 'Ayudha puja',
            'longname' => 'Ayudha puja',
            'seq' => 15,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'ayudhapuja',
        ],
        [
            'shortname' => 'Vijaya Dashami',
            'longname' => 'vijayadashami',
            'seq' => 16,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'vijayadashami',
        ],
        [
            'shortname' => 'Kannada Rajyotsava',
            'longname' => 'Kannada Rajyotsava',
            'seq' => 17,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'kannadarajyotsava',
        ],
        [
            'shortname' => 'Naraka Chaturdashi',
            'longname' => 'Naraka Chaturdashi',
            'seq' => 18,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'narakachaturdashi',
        ],
        [
            'shortname' => 'Bali Padyami',
            'longname' => 'Bali Padyami',
            'seq' => 19,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'balipadyami',
        ],
        [
            'shortname' => 'Christmas',
            'longname' => 'Christmas',
            'seq' => 20,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'christmas',
        ],

    ]);
}
}