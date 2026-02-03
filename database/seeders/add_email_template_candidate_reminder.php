<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class add_email_template_candidate_reminder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parent = DB::table('lookups')
        ->select('id')
        ->where('shortname', '=', 'Email')
        ->pluck('id');
    $quotes = ['[', ']'];
    $parentid = str_replace($quotes, '', $parent);

        DB::table('email_templates')->insert([
            [
                'template_name' => 'Candidate Reminder',
                'template_subject' => 'Candidate Reminder',
                'template_body' => 'Hi {{firstname}}, <br/>Your Verification Code is {{otp}}. This code will expire in 5 minutes<br/>',
                'template_signature' => '<p>Regards,<br />AgileSuite</p>',
                'can_override' => 'N',
                'slug' => 'forgot-pass',
                'template_type_id' => $parentid,
            ],
        ]);
    }
}
