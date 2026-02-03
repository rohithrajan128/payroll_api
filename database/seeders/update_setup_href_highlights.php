<?php

namespace Database\Seeders;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class update_setup_href_highlights extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $updateHrefSetup = Menu::where('title', 'Setup')->where('parent_id', 0)->value('id');
        Menu::where('id', $updateHrefSetup)->update([
            'href' => '#setup',
        ]);
    }
}
