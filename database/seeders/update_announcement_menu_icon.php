<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class update_announcement_menu_icon extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        {
            $updateAnnouncemnet = Menu::where('slug', 'announcements')->where('title', 'Announcements')->update([
                'icon' => 'fa fa-bullhorn',
            ]);

        }
    }
}
