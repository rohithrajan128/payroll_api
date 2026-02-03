<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_timesheet_taskname_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {  DB::table('lookups')->insert([
        [              
            'shortname' => 'TASKNAME',
            'longname' => 'TASKNAME',
            'seq' => 1,
            'parent_id' => 0,
            'icon' => '',
            'slug' => 'taskname'
        ],]); //

        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'TASKNAME')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

    DB::table('lookups')->insert([
        [
            'shortname' => 'Analysis',
            'longname' => 'Analysis',
            'seq' => 1,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Analysis',
        ],
         [
            'shortname' => 'Automation Testing',
            'longname' => 'Automation Testing',
            'seq' => 2,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Automation Testing',
        ],
        [
            'shortname' => 'Bug fixing',
            'longname' => 'Bug fixing',
            'seq' => 3,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Bug fixing',
        ],

        [
            'shortname' => 'Candidate calling',
            'longname' => 'Candidate calling',
            'seq' => 4,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Candidate calling',
        ],
        [
            'shortname' => 'Client calling',
            'longname' => 'Client calling',
            'seq' => 5,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Client calling',
        ],
        [
            'shortname' => 'Client Meeting',
            'longname' => 'Client Meeting',
            'seq' => 6,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Client Meeting',
        ],
        [
            'shortname' => 'Coordinating',
            'longname' => 'Coordinating',
            'seq' => 7,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Coordinating',
        ],
        [
            'shortname' => 'Designing/Planning',
            'longname' => 'Designing/Planning',
            'seq' => 8,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Designing/Planning',
        ],
        
        [
            'shortname' => 'Development',
            'longname' => 'Development',
            'seq' => 9,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Development',
        ],
        [
            'shortname' => 'Documentation',
            'longname' => 'Documentation',
            'seq' => 10,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Documentation',
        ],
        [
            'shortname' => 'Email Drafting',
            'longname' => 'Email Drafting',
            'seq' => 11,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Email Drafting',
        ],
        [
            'shortname' => 'Exit formalities',
            'longname' => 'Exit formalities',
            'seq' => 12,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Exit formalities',
        ],
        [
            'shortname' => 'Finance',
            'longname' => 'Finance',
            'seq' => 13,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Finance',
        ],
        [
            'shortname' => 'Interviewing',
            'longname' => 'Interviewing',
            'seq' => 14,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Interviewing',
        ],
        [
            'shortname' => 'Joining formalities',
            'longname' => 'Joining formalities',
            'seq' => 15,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Joining formalities',
        ],
        [
            'shortname' => 'Meeting',
            'longname' => 'Meeting',
            'seq' => 16,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'meeting',
        ],
        [
            'shortname' => 'Others',
            'longname' => 'Others',
            'seq' => 17,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Others',
        ],
        [
            'shortname' => 'Profile Sourcing',
            'longname' => 'Profile Sourcing',
            'seq' => 18,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Profile Sourcing',
        ],
        [
            'shortname' => 'Prototyping',
            'longname' => 'Prototyping',
            'seq' => 19,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Prototyping',
        ],
        [
            'shortname' => 'R&D',
            'longname' => 'R&D',
            'seq' => 20,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'R&D',
        ],
        [
            'shortname' => 'Reports',
            'longname' => 'Reports',
            'seq' => 21,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Reports',
        ],
        [
            'shortname' => 'Requirement Gathering',
            'longname' => 'Requirement Gathering',
            'seq' => 22,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Requirement Gathering',
        ],
        [
            'shortname' => 'Research',
            'longname' => 'Research',
            'seq' => 23,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Research',
        ],
        [
            'shortname' => 'Test Case Preparation',
            'longname' => 'Test Case Preparation',
            'seq' => 24,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Test Case Preparation',
        ],
        [
            'shortname' => 'Testing/Debugging',
            'longname' => 'Testing/Debugging',
            'seq' => 25,
            'parent_id' => $parentid,
            'icon' => '',
            'slug' => 'Testing/Debugging',
        ],

    ]);
   
    }
}
