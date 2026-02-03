<?php

namespace App\CustomClass;

use App\Models\CandidateInterviewComments;
use App\Models\LeadsTimeline;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Log;

class CustomFunctions
{

    public static function EmailContentParser($content, $data)
    {
        $content = str_replace('{{ ', '{{', $content);
        $content = str_replace(' }}', '}}', $content);
        $parsed = preg_replace_callback('/{{(.*?)}}/', function ($matches) use ($data) {
            list($shortCode, $index) = $matches;
            if (isset($data[$index])) {
                return $data[$index];
            } else {
                return '';
                //throw new Exception("Shortcode {$shortCode} not found in template id {$this->id}", 1);
            }
        }, $content);

        return $parsed;
    }

    public static function parseEmbeddedImageString($reqString, $folder_name)
    {
        $stt = $reqString; // string containing base64 encoded image files.
        preg_match('#data:image/(gif|png|jpeg);base64,([\w=+/]++)#', $stt, $x);
        while (isset($x[0])) {
            $imgdata = base64_decode($x[0]);
            $info = explode(";", explode("/", $x[0])[1])[0];
            $folderName = $folder_name;
            $safeName = Str::uuid() . '.png';
            $filewithpath = "storage/" . $folderName . '/' . $safeName;
            if (config('filesystems.default') == 's3') {
                Storage::disk('s3')->put($filewithpath, file_get_contents($x[0]));
                $stt = str_replace($x[0], Storage::disk('s3')->url($filewithpath), $stt);
            } else {
                Storage::disk('public')->put($folderName . '/' . $safeName, file_get_contents($x[0]));
                $stt = str_replace($x[0], asset('/' . $filewithpath), $stt);
            }
            preg_match('#data:image/(gif|png|jpeg);base64,([\w=+/]++)#', $stt, $x);
        }
        return $stt;
    }

    public static function leadTimelineUpdate($lead_id, $created_by, $type, $data1 = null, $data2 = null)
    {

        switch ($type) {
            case 'status_update':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Lead status changed from '$data1' to '$data2'.",
                ]);
                break;

            case 'create_lead':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Lead '$data1' created.",
                ]);
                break;

            case 'create_contact':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Added a new contact named '$data1'",
                ]);
                break;
            case 'update_contact':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated the contact details of '$data1'",
                ]);
                break;
            case 'make_primary_contact':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated '$data1' as the primary contact.",
                ]);
                break;
            case 'delete_contact':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Deleted the contact '$data1'",
                ]);
                break;
            case 'create_document':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Added a new document named '$data1'",
                ]);
                break;
            case 'update_document':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated the document details of '$data1'",
                ]);
                break;
            case 'delete_document':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Deleted the document '$data1'",
                ]);
                break;
            case 'create_note':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Added a new note",
                ]);
                break;
            case 'update_note':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated a note",
                ]);
                break;
            case 'delete_note':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Deleted a note",
                ]);
                break;
            case 'create_followup':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Added a new Followup",
                ]);
                break;
            case 'followup_update':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated the Followup details",
                ]);
                break;
            case 'followup_delete':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Deleted a Followup",
                ]);
                break;
            case 'update_logo':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated Lead logo",
                ]);
                break;
            case 'update_category':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Lead category changed from '$data1' to '$data2'.",
                ]);
                break;
            case 'p_contact_update':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Lead primary contact has been updated from '$data1' to '$data2'.",
                ]);
                break;
            case 'create_meeting':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Scheduled a new meeting named '$data1'",
                ]);
                break;
            case 'update_meeting':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated the meeting details of '$data1'",
                ]);
                break;
            case 'delete_meeting':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Deleted the meeting '$data1'",
                ]);
                break;
            case 'create_call_log':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Added a new Call Log",
                ]);
                break;
            case 'update_call_log':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Updated the Call Log",
                ]);
                break;
            case 'delete_call_log':
                LeadsTimeline::create([
                    'lead_id' => $lead_id,
                    'created_by' => $created_by,
                    'type' => $type,
                    'description' => "Deleted the Call Log",
                ]);
                break;

            default:
                Log::info('default case');
                break;
        }

    }

    public static function CandidateStatusComments($candidate_id, $job_id, $interview_status, $interview_status_comments)
    {
        CandidateInterviewComments::Create([
            'candidate_id' => $candidate_id,
            'job_id' => $job_id,
            'interview_status' => $interview_status,
            'interview_status_comments' => $interview_status_comments,
        ]);
    }

}
