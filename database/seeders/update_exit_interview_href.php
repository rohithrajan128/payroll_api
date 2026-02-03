<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
class update_exit_interview_href extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exit_interview_id = Menu::where('title', 'Exit Interview')->where('parent_id', 0)->update([
            'href' => '#exit_inteview',
        ]);
    }
}
