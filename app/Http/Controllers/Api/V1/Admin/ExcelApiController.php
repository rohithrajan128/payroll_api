<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateAppliedJobs;
use App\Models\CandidateSkill;
use App\Models\Cities;
use App\Models\Countries;
use App\Models\LookUp;
use App\Models\RecruitmentCandidates;
use App\Models\RecruitmentJob;
use App\Models\States;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception;

class ExcelApiController extends Controller
{
    /**
     * @function: to import country details.
     *
     * @author: Suprith S
     *
     * @created-on: 9 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function importCountryData(Request $request)
    {
        $this->validate($request, [
            'uploaded_file' => 'required|file|mimes:xls,xlsx',
        ]);

        $the_file = $request->file('uploaded_file');

        try {
            $spreadsheet = IOFactory::load($the_file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $row_limit = $sheet->getHighestDataRow();
            $column_limit = $sheet->getHighestDataColumn();
            $row_range = range(2, $row_limit);
            $column_range = range('F', $column_limit);
            $startcount = 2;
            $errorcount = 0;
            $data = array();
            $cityinsertcount = 0;
            foreach ($row_range as $row) {
                $data[] = [
                    'Country' => $sheet->getCell('A' . $row)->getValue(),
                    'State' => $sheet->getCell('B' . $row)->getValue(),
                    'City' => $sheet->getCell('C' . $row)->getValue(),
                ];

                if ($sheet->getCell('A' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.country') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('B' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.state') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('C' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.suburb') . $startcount . '.  ',
                    ];
                }
                $startcount++;
            }
            if ($errorcount == 0) {
                foreach ($data as $key => $value) {
                    $country = Countries::where('name', $value['Country'])->first();
                    if (!$country) {
                        $country = Countries::create([
                            'name' => $value['Country'],
                        ]);
                    }
                    $state = States::where('name', $value['State'])->where('country_id', $country->id)->first();
                    if (!$state) {
                        $state = States::create([
                            'name' => $value['State'],
                            'country_id' => $country->id,
                        ]);
                    }
                    $city = Cities::where('name', $value['City'])->where('state_id', $state->id)->where('country_id', $country->id)->first();
                    if (!$city) {
                        $cityinsertcount++;
                        Cities::create([
                            'name' => $value['City'],
                            'country_id' => $country->id,
                            'state_id' => $state->id,
                        ]);
                    }
                }
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.uploaded_successfully') . ' (' . $cityinsertcount . ' records inserted)']);
            } else {
                return response()->json(['status' => 'E', 'message' => $error_array]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to import country details.
     *
     * @author: Sowmya J
     *
     * @created-on: 20 Jan, 2023
     *
     * @updated-on: N/A
     */
    public function importHolidayListData(Request $request)
    {

        $this->validate($request, [
            'uploaded_file' => 'required|file|mimes:xls,xlsx',
        ]);

        $the_file = $request->file('uploaded_file');
        try {
            $spreadsheet = IOFactory::load($the_file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $row_limit = $sheet->getHighestDataRow();
            $column_limit = $sheet->getHighestDataColumn();
            $row_range = range(2, $row_limit);
            $column_range = range('F', $column_limit);
            $startcount = 2;
            $errorcount = 0;
            $data = array();
            foreach ($row_range as $row) {
                $data[] = [
                    'Date' => $sheet->getCell('A' . $row)->getValue(),
                    'HolidayName' => $sheet->getCell('B' . $row)->getValue(),
                    'HolidayType' => $sheet->getCell('C' . $row)->getValue(),
                ];

                if ($sheet->getCell('A' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.date') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('B' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.festivalname') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('C' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.holiday_type') . $startcount . '.  ',
                    ];
                }

                $startcount++;
            }
            if ($errorcount == 0) {
                $startcount = 2;
                $excel_holidays = collect();
                foreach ($data as $key => $value) {
                    $value['Date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value['Date'])->format('Y-m-d');

                    // $date = HrHolidayList::where('from_date', $value['Date'])->first();
                    $master_id = LookUp::where('shortname', $value['HolidayName'])->first();

                    if (!$master_id) {
                        $lookup_parent_id = Lookup::where('shortname', 'HOLIDAYS')->value('id');
                        $new_lookup_holiday = Lookup::where('parent_id', $lookup_parent_id)->create([
                            'shortname' => $value['HolidayName'],
                            'longname' => $value['HolidayName'],
                            'seq' => 1,
                            'parent_id' => $lookup_parent_id,
                            'icon' => '',
                        ]);
                        $mastre_id = $new_lookup_holiday;
                    }
                    $holiday_type = LookUp::where('shortname', $value['HolidayType'])->value('shortname');
                    $dayNameHoliday = Carbon::parse($value['Date'])->format('l');

                    if ($holiday_type == '') {

                        $errorcount++;
                        $error_array[] = [
                            trans('returnmessage.checklocation') . $startcount . '.  ',
                        ];
                        return response()->json(['status' => 'E', 'message' => $error_array]);
                    }
                    // if ($master_id == '') {

                    //     $errorcount++;
                    //     $error_array[] = [
                    //         trans('returnmessage.checkfestival') . $startcount . '.  ',
                    //     ];
                    //     return response()->json(['status' => 'E', 'message' => $error_array]);
                    // }
                    if ($value['Date']) {
                        $excel_holidays = $excel_holidays->push((object) ['id' => 0, 'holiday_date' => $value['Date'], 'holiday_type' => $holiday_type, 'master_id' => $master_id, 'dayname' => $dayNameHoliday]);
                    }
                    $startcount++;
                }

                if ($errorcount == 0) {

                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.inserted_successfully')
                        , 'holidays' => $excel_holidays]);} else {
                    return response()->json(['status' => 'E', 'message' => $error_array]);
                }
            } else {
                return response()->json(['status' => 'E', 'message' => $error_array]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to import country details.
     *
     * @author: Dion
     *
     * @created-on: 9 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function importCandidateProfile(Request $request)
    {
        // $this->validate($request, [
        //     'uploaded_file' => 'required|file|mimes:xls,xlsx',
        // ]);
        $validator = Validator::make($request->all(), [
            'uploaded_file' => 'required|mimes:xls,xlsx',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);

        }

        $the_file = $request->file('uploaded_file');
        try {
            $logged_in_employee = Auth::user();
            $spreadsheet = IOFactory::load($the_file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $row_limit = $sheet->getHighestDataRow();
            $column_limit = $sheet->getHighestDataColumn();
            $row_range = range(2, $row_limit);
            $column_range = range('F', $column_limit);
            $startcount = 2;
            $errorcount = 0;
            $data = array();
            foreach ($row_range as $row) {
                $data[] = [
                    'salutation' => $sheet->getCell('A' . $row)->getValue(),
                    'name' => $sheet->getCell('B' . $row)->getValue(),
                    'email' => $sheet->getCell('C' . $row)->getValue(),
                    'country_code' => $sheet->getCell('D' . $row)->getValue(),
                    'mobile' => $sheet->getCell('E' . $row)->getValue(),
                    'candidate_gender' => $sheet->getCell('F' . $row)->getValue(),
                    // 'current_designation' => $sheet->getCell('G' . $row)->getValue(),
                    'preferred_employment_type' => $sheet->getCell('G' . $row)->getValue(),
                    'position_applied_for' => $sheet->getCell('H' . $row)->getValue(),
                    'candidate_skills' => $sheet->getCell('I' . $row)->getValue(),
                    'current_company' => $sheet->getCell('J' . $row)->getValue(),
                    'current_location' => $sheet->getCell('K' . $row)->getValue(),
                    'total_experience_year' => $sheet->getCell('L' . $row)->getValue(),
                    'total_experience_months' => $sheet->getCell('M' . $row)->getValue(),
                    'relevant_experience_year' => $sheet->getCell('N' . $row)->getValue(),
                    'relevant_experience_months' => $sheet->getCell('O' . $row)->getValue(),
                    'current_ctc' => $sheet->getCell('P' . $row)->getValue(),
                    'expected_ctc' => $sheet->getCell('Q' . $row)->getValue(),
                    'notice_period' => $sheet->getCell('R' . $row)->getValue(),
                    'willing_to_travel' => $sheet->getCell('S' . $row)->getValue(),
                    'passport_expiry' => $sheet->getCell('T' . $row)->getValue(),

                ];
                if ($sheet->getCell('A' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.salutation') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('B' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.name') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('C' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.email') . $startcount . '.  ',
                    ];
                }
                $valid_email = $sheet->getCell('C' . $row)->getValue();
                if ($sheet->getCell('C' . $row)->getValue() != null && !filter_var($valid_email, FILTER_VALIDATE_EMAIL)) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.invalid_email') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('D' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.country_code') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('E' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.mobile') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('F' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.candidate_gender') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('G' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.preferred_employment_type') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('H' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.position_applied_for') . $startcount . '.  ',
                    ];
                } else {
                    $job_data = RecruitmentJob::where('job_title', $sheet->getCell('H' . $row)->getValue())->first();
                    if (!$job_data) {

                        $errorcount++;
                        $error_array[] = [
                            trans('returnmessage.job_not_found') .' '. $startcount . '.  ',
                        ];
                    }

                }
                if ($sheet->getCell('I' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.candidate_skills') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('J' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.current_company') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('K' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.current_location') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('L' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.total_experience_year') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('M' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.total_experience_months') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('N' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.relevant_experience_year') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('O' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.relevant_experience_months') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('P' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.current_ctc') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('Q' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.expected_ctc') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('R' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.notice_period') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('S' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.willing_to_travel') . $startcount . '.  ',
                    ];
                }
                if ($sheet->getCell('T' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.passport_expiry') . $startcount . '.  ',
                    ];
                }

                $startcount++;
            }
            if ($errorcount == 0) {
                $record_count = 0;
                foreach ($data as $key => $value) {
                    DB::beginTransaction();

                    $lookup_skills_parent = LookUp::where('shortname', 'TECHNICAL_SKILLS_HEADER')->value('id');

                    $candiate_skills_array = explode(',', $value['candidate_skills']);
                    $candiate_position_applied = explode(',', $value['position_applied_for']);
                    $candiate_preferred_type = explode(',', $value['preferred_employment_type']);
                    //    $value['candidate_skills'];

                    $candidate_profile = RecruitmentCandidates::where('email', $value['email'])->exists();
                    if (!$candidate_profile) {
                        $candidate_profile = RecruitmentCandidates::create([
                            'salutation' => $value['salutation'],
                            'name' => $value['name'],
                            'email' => $value['email'],
                            'mobile' => $value['mobile'],
                            'country_code' => $value['country_code'],
                            'candidate_gender' => $value['candidate_gender'],
                            'emp_type_looking' => json_encode($candiate_preferred_type),
                            'current_company' => $value['current_company'],
                            'current_location' => $value['current_location'],
                            'total_experience_year' => $value['total_experience_year'],
                            'total_experience_months' => $value['total_experience_months'],
                            'relevant_experience' => $value['relevant_experience_year'],
                            'relevant_experience_months' => $value['relevant_experience_months'],
                            'current_ctc' => $value['current_ctc'],
                            'expected_ctc' => $value['expected_ctc'],
                            'notice_period' => $value['notice_period'],
                            'willing_to_travel' => $value['willing_to_travel'],
                            'passport_expiry' => $value['passport_expiry'],
                            'created_by' => Auth::user()->emp_id,
                        ]);
                        $record_count++;
                        if (sizeOf($candiate_skills_array) > 0) {
                            foreach ($candiate_skills_array as $skills) {
                                CandidateSkill::create([
                                    'candidate_id' => $candidate_profile->id,
                                    'skills' => $skills,

                                ]);
                                if (!LookUp::where('shortname', '=', $skills)->exists()) {
                                    LookUp::where('parent_id', $lookup_skills_parent)->Create([
                                        'shortname' => $skills,
                                        'longname' => $skills,
                                    ]);

                                }
                            }
                        }
                        if (sizeOf($candiate_position_applied) > 0) {
                            foreach ($candiate_position_applied as $job_name) {
                                $job_id = RecruitmentJob::where('job_title', $job_name)->value('id');

                                CandidateAppliedJobs::create([
                                    'candidate_id' => $candidate_profile->id,
                                    'position_applied_for' => $job_id,
                                    'job_status' => 'New',
                                ]);
                            }

                        }
                    }
                    //     RecruitmentAudits::create([
                    //         'candidate_id' => $candidate_profile->id,
                    //         'created_by' => $logged_in_employee->hr_employee->id,
                    //     ]);
                    // }
                    DB::commit();

                }

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.uploaded_successfully') . ' (' . $record_count . ' records inserted)']);
            } else {
                return response()->json(['status' => 'E', 'message' => $error_array]);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}
