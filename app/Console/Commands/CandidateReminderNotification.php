<?php

namespace App\Console\Commands;

use App\Models\CandidateReminder;
// use App\Models\EmailTemplate;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CandidateReminderNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'candidate:reminderNotification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        try {
            $all_candidate_details = CandidateReminder::leftJoin('hr_employee', 'candidate_reminder.created_by',
                '=', 'hr_employee.id')->where('candidate_reminder.status', 1)->where('remainder_date', '=', Carbon::now()->format('Y-m-d'))->select('device_token', 'candidate_reminder.*')->get();
            if (sizeof($all_candidate_details) > 0) {

                foreach ($all_candidate_details as $candidate_details) {
                    $SERVER_API_KEY = config('values.MIX_FIREBASE_API');

                    $data = [
                        "registration_ids" => [$candidate_details->device_token],
                        "notification" => [
                            "title" => $candidate_details->title,
                            "body" => $candidate_details->description . ' ' . '@' . ' ' . $candidate_details->remainder_date
                            . ' ' . '@' . ' ' . $candidate_details->remainder_time,
                        ],
                    ];

                    $dataString = json_encode($data);

                    $headers = [
                        'Authorization: key=' . 'AAAAcDVG4Ds:APA91bHR7htUpXhIaVhuZPckVg2fkKI1369kMdxYW0HDOrOW5Jm6AXhPjDnDragWdviIjYeaE7cWbAjwPv00cpftZG--VzvqjvswcwXxzRmB65C1M-Oy_R9c_nIqEKkNnrZyPRy2rDvn',
                        'Content-Type: application/json',

                    ];

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
                    $response = curl_exec($ch);
                    Log::info($response);
                    if ($response === false) {
                        die(curl_error($ch));
                    }

                    //  $emailTemplate = EmailTemplate::where('template_name', 'CandidateReminder')->first();
                    //  if (isset($emailTemplate)) {
                    //      $actionText = null;
                    //      $actionUrl = null;
                    //      $userdata = ['firstname' => $request->firstname, 'password' => $generated_password];
                    //      $parsedSubject = CustomFunctions::EmailContentParser($emailTemplate->template_subject, $userdata);
                    //      $parsedContent = CustomFunctions::EmailContentParser($emailTemplate->template_body, $userdata);
                    //      $paresedSignature = CustomFunctions::EmailContentParser($emailTemplate->template_signature, $userdata);
                    //      Mail::to($request->official_email)->send(new UserRegistrationMail($parsedSubject, $parsedContent, $paresedSignature, $actionText, $actionUrl));
                    //  }
                }
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'errordata' => $e->getmessage()]);

        }
    }
}
