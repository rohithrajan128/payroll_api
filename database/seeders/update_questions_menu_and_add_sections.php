<?php

namespace Database\Seeders;
use DB;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class update_questions_menu_and_add_sections extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        {
            $updateQuestion = Menu::where('href', 'questions')->where('title', 'Questions')->update([
                                'href' => '#question'
                    ]);

                $parentQuestion = DB::table('menus')
                ->select('id')
                ->where('title', '=', 'Questions')
                ->where('slug','questions')
                ->pluck('id');
            $quotes = ['[', ']'];
            $parentidQuestion = str_replace($quotes, '', $parentQuestion);

            DB::table('menus')->insert([
               
                [
                    'is_header' => 0,
                    'title' => 'Sections',
                    'href' => 'question_sections',
                    'parent_id' => $parentidQuestion,
                    'seq' => 1,
                    'icon' => '',
                    'slug' => 'sections',
                ],
                [
                    'is_header' => 0,
                    'title' => 'Questions',
                    'href' => 'questions',
                    'parent_id' => $parentidQuestion,
                    'seq' => 2,
                    'icon' => '',
                    'slug' => 'questions-1',
                ],
            ]);
        }
    }
}
