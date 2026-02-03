<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Seeder;

class add_questions_menu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        {
            DB::table('menus')->insert([
                [
                    'is_header' => 0,
                    'title' => 'Questions',
                    'href' => 'questions',
                    'parent_id' => 0,
                    'seq' => 12,
                    'icon' => 'fa fa-question-circle-o',
                    'slug' => 'questions',
                ],
            ]);
        }
    }
}
