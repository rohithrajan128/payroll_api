<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_lookup_todo_status extends Seeder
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
                'shortname' => 'TODO_STATUS',
                'longname' => 'TODO_STATUS',
                'seq' => 51,
                'parent_id' => 0,
                'icon' => '',
                'slug' => 'todo_status',
            ]]); //

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'TODO_STATUS')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('lookups')->insert([
            [
                'shortname' => 'To Do',
                'longname' => 'To Do',
                'seq' => 1,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'todo_1',
            ],
            [
                'shortname' => 'In Progress',
                'longname' => 'In Progress',
                'seq' => 2,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'in_progress-2',
            ],
            [
                'shortname' => 'Completed',
                'longname' => 'Completed',
                'seq' => 3,
                'parent_id' => $parentid,
                'icon' => '',
                'slug' => 'completed-2',
            ],
            
        ]);
    }
}
