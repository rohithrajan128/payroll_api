<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class add_menu_remaining_dashboards_for_hr extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Employee',
                'href' => 'employeedetails',
                'parent_id' => 0,
                'seq' => 21,
                'icon' => 'fa fa-user',
                'slug' => 'employee-1',
            ],
            [
                'is_header' => 0,
                'title' => 'Reports',
                'href' => 'reports',
                'parent_id' => 0,
                'seq' => 22,
                'icon' => 'fa fa-bar-chart',
                'slug' => 'reports',
            ],
            [
                'is_header' => 0,
                'title' => 'Recruitment',
                'href' => '#recruitment',
                'parent_id' => 0,
                'seq' => 23,
                'icon' => 'fa fa-users',
                'slug' => 'recruitment',
            ],
            [
                'is_header' => 0,
                'title' => 'Profile/Resume Creation',
                'href' => 'profileresumecreation',
                'parent_id' => 0,
                'seq' => 24,
                'icon' => 'fa fa-file-text',
                'slug' => 'profile_resume_creation',
            ],
            [
                'is_header' => 0,
                'title' => 'To Do Lists',
                'href' => 'todolist',
                'parent_id' => 0,
                'seq' => 25,
                'icon' => 'fa fa-list-alt',
                'slug' => 'todolist',
            ],
            [
                'is_header' => 0,
                'title' => 'Contacts',
                'href' => 'contacts',
                'parent_id' => 0,
                'seq' => 26,
                'icon' => 'fa fa-users',
                'slug' => 'contacts-1',
            ],

        ]);

        $parentRecr = DB::table('menus')
            ->select('id')
            ->where('title', '=', 'Recruitment')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentidRecr = str_replace($quotes, '', $parentRecr);

        DB::table('menus')->insert([
            [
                'is_header' => 0,
                'title' => 'Job Openings',
                'href' => 'jobopenings',
                'parent_id' => $parentidRecr,
                'seq' => 1,
                'icon' => '',
                'slug' => 'job_openings',
            ],
            [
                'is_header' => 0,
                'title' => 'Candidates',
                'href' => 'candidates',
                'parent_id' => $parentidRecr,
                'seq' => 2,
                'icon' => '',
                'slug' => 'candidates',
            ],
            [
                'is_header' => 0,
                'title' => 'Interview',
                'href' => 'interview',
                'parent_id' => $parentidRecr,
                'seq' => 3,
                'icon' => '',
                'slug' => 'interview',
            ],
            [
                'is_header' => 0,
                'title' => 'Contacts',
                'href' => 'contactsrecruitmnet',
                'parent_id' => $parentidRecr,
                'seq' => 4,
                'icon' => '',
                'slug' => 'contacts-2',
            ],

        ]);
    }
}
