<?php

namespace Database\Seeders;
use App\Models\Menu;
use Illuminate\Database\Seeder;
class update_timesheet_href_highlights extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $updateHref = Menu::where('slug', 'timesheet')->where('parent_id', 0)->where('title','Timesheet')->value('id');
        Menu::where('id', $updateHref)->update([
            'href' => '#timesheets',
        ]);
    }
}
