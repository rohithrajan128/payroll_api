<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\LookUp;
class update_telengu_lang_spelling extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      $updateTeleguLang =  LookUp::where('longname','Telungu')->where('shortname','Telungu')->update(
            [
                'shortname' => 'Telugu',
                'longname' => 'Telugu',
                'slug' => 'telugu',
            ],
        );
    }
}
