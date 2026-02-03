<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplyLeave;
use App\Models\HrEmployee;
use App\Models\HrHolidayList;
use App\Models\LookUp;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class HrHolidayListController extends Controller
{

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 4 Jan, 2023
     *
     * @updated-on:11 Jan,2023
     */
    public function getholidaysandleaves($user_id)
    {
        try {
            $fndOrg = HrEmployee::where('id', $user_id)->value('org_id');
            $holiday = HrHolidayList::where('org_site', $fndOrg)->with('fetchHolidaytype', 'fetchSiteDetails')->orderBy('from_date', 'ASC')->get();
            $employeeWorkingdays = HrEmployee::where('id', $user_id)->first();
            $week_offdates = json_decode($employeeWorkingdays->working_days);
            $alldays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
            $week_offs = collect();
            if ($week_offdates) {
                $checkday = 'false';
                foreach ($alldays as $day) {
                    $checkday = 'false';
                    foreach ($week_offdates as $date) {
                        if ($date == $day) {
                            $checkday = 'true';
                        }
                    }
                    if ($checkday == 'false') {
                        $week_offs = $week_offs->push((object) ['weekoffs' => $day]);
                    }

                }
            }

            $leaves = ApplyLeave::where('emp_id', $user_id)->where('status', '!=', 'Cancelled')->get();
            
            $leaveDates = collect();
            $leaves->map(function ($item, $key) use ($leaveDates) {
                $dateRange = CarbonPeriod::create($item->start_date, $item->end_date);
                $dates = array_map(fn($date) => $date->format('Y-m-d'), iterator_to_array($dateRange));

                foreach ($dates as $date) {
                    $leaveDates = $leaveDates->push((object) [
                        'leaves' => $date,
                    ]);
                }
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getholidays'), 'holidays' => $holiday, 'weekoff' => $week_offs, 'leaves' => $leaves, 'leaveDates' => $leaveDates]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedholidaysget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function getHolidayFilter(Request $request)
    {

        try {

            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');


            // if ($request->year_applicable >= 1 && $request->location == null && $request->organisation == null) {
                $holiday = HrHolidayList::with('fetchHolidaytype', 'fetchSiteDetails')->where('org_site',$org_id)->where('site_id',$site_id)->orderBy('from_date', 'ASC')->
                    where('year', $request->year_applicable)->get();
            // }
            // if ($request->year_applicable >= 1 && $request->location >= 1 && $request->organisation == null) {
            //     $holiday = HrHolidayList::with('fetchHolidaytype', 'fetchSiteDetails')->orderBy('from_date', 'ASC')->
            //         where('year', $request->year_applicable)->where('site_id', $request->location)->get();
            // }
            // if ($request->year_applicable >= 1 && $request->location == null && $request->organisation >= 1) {
            //     $holiday = HrHolidayList::with('fetchHolidaytype', 'fetchSiteDetails')->orderBy('from_date', 'ASC')->
            //         where('year', $request->year_applicable)->where('org_site', $request->organisation)->get();
            // }
            // if ($request->year_applicable >= 1 && $request->location >= 1 && $request->organisation >= 1) {
            //     $holiday = HrHolidayList::with('fetchHolidaytype', 'fetchSiteDetails')->orderBy('from_date', 'ASC')->
            //         where('year', $request->year_applicable)->where('org_site', $request->organisation)
            //         ->where('site_id', $request->location)->get();
            // }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getholidays'), 'data' => $holiday]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedholidaysget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 4 Jan, 2023
     *
     * @updated-on: N/A
     */
    public function saveHoliday(Request $request)
    {
        try {

            $currenttime = date('Y-m-d h:i:s');
            if ($request->holiday_list[0]['id'] >= 1) {
                $checkHolidayAdded = HrHolidayList::where('site_id', $request->holiday['site_id'])->
                    where('org_site', $request->holiday['company'])->where('year', $request->holiday['year_applicable'])->
                    where('master_id', $request->holiday_list[0]['master_id']['id'])->where('id', '!=', $request->holiday_list[0]['id'])->first();
                if ($checkHolidayAdded) {
                    return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.holidayexist')]);
                } else {
                    $updateHoliday = HrHolidayList::where('id', $request->holiday_list[0]['id'])->update([
                        'master_id' => $request->holiday_list[0]['master_id']['id'],
                        'from_date' => $request->holiday_list[0]['holiday_date'],
                        'day' => $request->holiday_list[0]['dayname'],
                        'holiday_type' => $request->holiday_list[0]['holiday_type'],
                        'updated_at' => $currenttime,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'Holidays' => $updateHoliday]);
                }

            } else {
                $sitenamemake = '#';
                $holidayChecking = 0;
                foreach ($request->holiday_list as $checklist) {
                    foreach ($request->holiday['site_id'] as $checksite) {
                        $holidayExist = HrHolidayList::where('site_id', $checksite)->where('org_site', $request->holiday['company'])
                            ->where('master_id', $checklist['master_id']['id'])->where('year', $request->holiday['year_applicable'])->first();
                        if ($holidayExist) {
                            $holidayChecking = $holidayChecking + 1;
                        }
                    }
                }

                foreach ($request->holiday['site_id'] as $checksite) {
                    $sitenamemake = ($sitenamemake . "" . $checksite);
                }
                $unique_id_holiday = ($sitenamemake . "" . $request->holiday['year_applicable'] . "-" . $request->holiday['company']);

                if ($holidayChecking >= 1) {
                    return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.holidayexist')]);
                } else {
                    $yearIsapplicable = 'true';
                    foreach ($request->holiday_list as $list) {
                        if (Carbon::parse($list['holiday_date'])->format('Y') != $request->holiday['year_applicable']) {
                            $yearIsapplicable = 'false';
                        }
                    }
                    if ($yearIsapplicable == 'true') {
                        foreach ($request->holiday_list as $list) {
                            foreach ($request->holiday['site_id'] as $site) {
                                $holidays = HrHolidayList::create([
                                    'master_id' => $list['master_id']['id'],
                                    'day' => $list['dayname'],
                                    'holiday_type' => $list['holiday_type'],
                                    'from_date' => $list['holiday_date'],
                                    'org_site' => $request->holiday['company'],
                                    'site_id' => $site,
                                    'unique_id_holiday' => $unique_id_holiday,
                                    'year' => $request->holiday['year_applicable'],
                                    'created_by' => $request->holiday['userID'],
                                    'created_at' => $currenttime,
                                ]);
                            }
                        }
                        return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'Holidays' => $holidays]);
                    } else {
                        return response()->json(['status' => 'NOYEAR', 'message' => trans('returnmessage.addedwrongyear')]);
                    }

                }
            }

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function fetchHoliday(Request $request)
    {
        try {

            $holiday_find = HrHolidayList::where('slug', $request->slug)->first();
            $holiday_site = $holiday_find->site_id;
            $holiday_year = $holiday_find->year;
            $holiday_org = $holiday_find->org_site;

            $holiday = HrHolidayList::where('site_id', $holiday_site)->where('year', $holiday_year)->where('org_site', $holiday_org)
                ->where('slug', $request->slug)->get();
            $holiday->map(function ($item, $key) {
                $item['master_id'] = LookUp::where('id', $item->master_id)->first();
                $item['dayname'] = $item->day;
                $item['holiday_date'] = $item->from_date;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getholidays'), 'holiday' => $holiday
                , 'location_id' => $holiday_site, 'organisation' => $holiday_org, 'year' => $holiday_year]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedholidaysget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 4 Jan, 2023
     *
     * @updated-on: N/A
     */
    public function deleteHoliday($id)
    {
        try {
            $holiday = HrHolidayList::where('id', $id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'holiday' => $holiday]);
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 10 Jan, 2023
     *
     * @updated-on: N/A
     */
    public function deleteHolidayBySlug(Request $slug)
    {

        try {
            $slugcheck = HrHolidayList::where('slug', $slug->slug)->first();

            if ($slugcheck) {
                $holiday = HrHolidayList::where('slug', $slug->slug)->delete();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.delholiday'), 'data' => $holiday]);} else {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.slugnotexist')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelasset'), 'errordata' => $e->getmessage()]);
        }
    }
    public function AddHolidaysLookups(Request $request)
    {
        $getparentid = LookUp::where('shortname', $request->lookup)->value('id');
        try {
            $createLookUp = LookUp::create([
                'parent_id' => $getparentid,
                'longname' => $request->skills,
                'shortname' => $request->skills,
                'status' => 1,
            ]);

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lookupid' => $createLookUp]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }


    public function getEmpWeekoffAndHolidays($user_id)
    {
        try {
        
            $fndOrg = HrEmployee::where('id', $user_id)->value('org_id');
            $holiday_dates = HrHolidayList::where('org_site', $fndOrg)->with('fetchHolidaytype', 'fetchSiteDetails')->orderBy('from_date', 'ASC')->get();
            $holiday = [];
           foreach($holiday_dates as $date){
                array_push($holiday, $date->from_date);
            };
            $employeeWorkingdays = HrEmployee::where('id', $user_id)->first();
            $week_offdates = json_decode($employeeWorkingdays->working_days);
            $alldays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
            $week_offs = [];
            if ($week_offdates) {
                $checkday = 'false';
                foreach ($alldays as $day) {
                    $checkday = 'false';
                    foreach ($week_offdates as $date) {
                        if ($date == $day) {
                            $checkday = 'true';
                        }
                    }
                    if ($checkday == 'false') {
                        array_push($week_offs,$day);
                    }

                }
            }
       
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getholidays'), 'holidays' => $holiday, 'weekoff' => $week_offs]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedholidaysget'), 'errordata' => $e->getmessage()]);
        }
    }
}
