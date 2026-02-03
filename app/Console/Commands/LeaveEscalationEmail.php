<?php

namespace App\Console\Commands;

use App\Models\ApplyLeave;
use App\Models\AssignManager;
use App\Models\HrEmployee;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\EmailTemplate;
use App\CustomClass\CustomFunctions;
use Log;
use App\Jobs\EmpleaveApproval;

class LeaveEscalationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaveescalation:mail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Leave escalation E-mail to the Manger When Manager did not approve Leave after 2 days of the leave applied date ';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $applied_leave_details = ApplyLeave::where('status', 'Pending')->whereDate('created_at', Carbon::now()->subDays(2)->format('Y-m-d'))->get(); 
        if (count($applied_leave_details) > 0) {
            foreach ($applied_leave_details as $applied_leave) {
                $emp_assign_manager = AssignManager::where('emp_id', $applied_leave->emp_id)->where('is_primary', 1)->with(['empnamefetch' => function ($query) {
                    $query->select('id', 'firstname');
                }])->first();
                $emp_name= HrEmployee::where('id', $applied_leave->emp_id)->value('firstname');
            
                $todayDate = Carbon::now()->format('Y-m-d');
                $emailTemplate = EmailTemplate::where('template_name', 'Remainder for Leave Approval')->first();
                if ($emailTemplate) {
                    $actionText = null;
                    $actionUrl = null;
                    $email_data = ['manager_name' => $emp_assign_manager->empnamefetch->firstname, 'candidate_name' => $emp_name, 'start_date' => Carbon::parse($applied_leave->start_date)->format('d-m-Y'), 'end_date' => Carbon::parse($applied_leave->end_date)->format('d-m-Y')];
                    $parsedSubject = CustomFunctions::EmailContentParser($emailTemplate->template_subject, $email_data);
                    $parsedBody = CustomFunctions::EmailContentParser($emailTemplate->template_body, $email_data);
                    $parsedSignature = CustomFunctions::EmailContentParser($emailTemplate->template_signature, $email_data);
                    // Mail::to($PrimaryProjectmanagerID->empnamefetch->user_email)->send(new EmpleaveApprovalMail($parsedSubject, $parsedContent, $parsedSignature, $actionText, $actionUrl));
                    $email = $emp_assign_manager->empnamefetch->user_email;
                    $email_template1 = ['action_text' => $actionText, 'actionUrl' => $actionUrl, 'parsedSubject' => $parsedSubject, 'parsedSignature' => $parsedSignature];
                    dispatch(new EmpleaveApproval($email, $parsedSubject, $parsedBody, $parsedSignature, $actionText, $actionUrl, ));
                }

            }

        }
    }
}
