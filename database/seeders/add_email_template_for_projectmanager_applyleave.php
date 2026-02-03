<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_email_template_for_projectmanager_applyleave extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $parent_parent_ID = DB::table('lookups')
            ->select('id')
            ->where('slug', '=', 'temptype')
            ->pluck('id');
        $quotes = ['[', ']'];
        $parent_parentID = str_replace($quotes, '', $parent_parent_ID);

        $parent = DB::table('lookups')
            ->select('id')
            ->where('shortname', '=', 'Email')
            ->where('parent_id', '=' ,$parent_parentID )
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);

        DB::table('email_templates')->insert([
           
            [
                'template_name' => 'Leave Approval',
                'template_subject' => 'Leave Approval',
                'template_body' => 'Hi {{manager_name}},<br/> {{candidate_name}} has applied a leave on {{start_date}} to {{end_date}}.<br/><br/> Please ensure you get approval before leave.',
                'template_signature' => '<br/><p>Regards,<br />AgileSuite</p>',
                'can_override' => 'N',
                'slug' => 'leave_approval',
                'template_type_id' => $parentid,
            ],
        ]);
    }
}
