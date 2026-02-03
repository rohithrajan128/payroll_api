<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_employee_questions_lookups_value extends Seeder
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
                'shortname' => 'YESORNO',
                'longname' => 'YESORNO',
                'seq' => 30,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'yesorno'
            ],]);

        DB::table('lookups')->insert([
            [              
                'shortname' => 'RATING_LOV',
                'longname' => 'RATING_LOV',
                'seq' => 31,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'rating_lov'
            ],]);

        $parentYesorNo = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'YESORNO')
        ->pluck('id');
    $quotesyesorno = ['[', ']'];
    $parentid_yes_or_no = str_replace($quotesyesorno, '', $parentYesorNo);

        $parentRating = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'RATING_LOV')
        ->pluck('id');
    $quotesrating = ['[', ']'];
    $parentid_rating = str_replace($quotesrating, '', $parentRating);


    DB::table('lookups')->insert([
        [
            'shortname' => 'Yes',
            'longname' => 'YES',
            'seq' => 1,
            'parent_id' => $parentid_yes_or_no,
            'icon' => '',
            'slug' => 'yes-1',
        ],
        [
            'shortname' => 'No',
            'longname' => 'No',
            'seq' => 2,
            'parent_id' => $parentid_yes_or_no,
            'icon' => '',
            'slug' => 'no-1',
        ],

    ]);


    DB::table('lookups')->insert([
        [
            'shortname' => 'Excellent',
            'longname' => 'Excellent',
            'seq' => 1,
            'parent_id' => $parentid_rating,
            'icon' => '',
            'slug' => 'excellent',
        ],
        [
            'shortname' => 'Good',
            'longname' => 'Good',
            'seq' => 2,
            'parent_id' => $parentid_rating,
            'icon' => '',
            'slug' => 'good',
        ],
        [
            'shortname' => 'Average',
            'longname' => 'Average',
            'seq' => 3,
            'parent_id' => $parentid_rating,
            'icon' => '',
            'slug' => 'average',
        ],
        [
            'shortname' => 'Below Average',
            'longname' => 'Below Average',
            'seq' => 4,
            'parent_id' => $parentid_rating,
            'icon' => '',
            'slug' => 'below-average',
        ],
        [
            'shortname' => 'Poor',
            'longname' => 'Poor',
            'seq' => 5,
            'parent_id' => $parentid_rating,
            'icon' => '',
            'slug' => 'poor',
        ],

    ]);
    }
}
