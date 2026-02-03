<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class add_lookup_job_type_seeder extends Seeder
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
                'shortname' => 'JOB_TYPE',
                'longname' => 'JOB_TYPE',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'jobtype'
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'JOB_TYPE')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'On Payroll',
            'longname' => 'On Payroll',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'onpayroll',
        ],
        [
            'shortname' => 'On Contract',
            'longname' => 'On Contract',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'oncontract',
        ],
        [
            'shortname' => 'Contract to Hire',
            'longname' => 'Contract to Hire',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'contracttohire',
        ],
        [
            'shortname' => 'Free Lancer',
            'longname' => 'Free Lancer',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'freelancer',
        ]
    ]);
       DB::table('lookups')->insert([
            [              
                'shortname' => 'MODE_OF_WORK',
                'longname' => 'MODE_OF_WORK',
                'seq' => 1,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'modeofwork'
            ],]);

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'MODE_OF_WORK')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Onsite',
            'longname' => 'Onsite',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'onsite',
        ],
        [
            'shortname' => 'Work from Office',
            'longname' => 'Work from Office',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'workfromoffice',
        ],
        [
            'shortname' => 'Remote',
            'longname' => 'Remote',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'remote',
        ]
    ]);
    }
}
