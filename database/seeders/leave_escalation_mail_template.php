<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class leave_escalation_mail_template extends Seeder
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
            ->where('parent_id', '=', $parent_parentID)
            ->pluck('id');
        $quotes = ['[', ']'];
        $parentid = str_replace($quotes, '', $parent);
        DB::table('email_templates')->insert([
            [
                'template_name' => 'Remainder for Leave Approval',
                'template_subject' => 'Remainder Leave Approval',
                'template_body' => 'Hi {{manager_name}},<br/> {{candidate_name}} has applied a leave on {{start_date}} to {{end_date}}.<br/><br/>',
                'template_signature' => '<br/><p>Regards,<br />AgileSuite</p>',
                'can_override' => 'N',
                'slug' => 'remainder-leave-approval',
                'template_type_id' => $parentid,
            ],
        ]);
    }
}
