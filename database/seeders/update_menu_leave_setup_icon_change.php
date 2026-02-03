<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class update_menu_leave_setup_icon_change extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $leave_setup_id = Menu::where('title', 'Leave Setup')->where('parent_id', 0)->update([
            'icon' => 'fa fa-cog',
        ]);

    }
}
