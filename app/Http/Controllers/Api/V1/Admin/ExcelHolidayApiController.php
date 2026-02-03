<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\FndSite;
use App\Models\HrHolidayList;
use App\Models\LookUp;
use Illuminate\Http\Request;
use Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception;

class ExcelHolidayApiController extends Controller
{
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
            $holidayinsertcount = 0;
            foreach ($row_range as $row) {
                $data[] = [
                    'Date' => $sheet->getCell('A' . $row)->getValue(),
                    'Day' => $sheet->getCell('B' . $row)->getValue(),
                    'FestivalName' => $sheet->getCell('C' . $row)->getValue(),
                    'Location' => $sheet->getCell('D' . $row)->getValue(),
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
                        trans('returnmessage.day') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('C' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.festivalname') . $startcount . '.  ',
                    ];
                }

                if ($sheet->getCell('D' . $row)->getValue() == null) {
                    $errorcount++;
                    $error_array[] = [
                        trans('returnmessage.location') . $startcount . '.  ',
                    ];
                }

                $startcount++;
            }
            if ($errorcount == 0) {
                $startcount=2;
                foreach ($data as $key => $value) {
                  
                    $value['Date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value['Date'])->format('Y-m-d');

                    $date = HrHolidayList::where('from_date', $value['Date'])->first();
                    $master_id = LookUp::where('shortname', $value['FestivalName'])->first();
                    $site_id = FndSite::where('location_id', $value['Location'])->first();
                 
                    if ($site_id == '') {
                    
                        $errorcount++;
                        $error_array[] = [
                            trans('returnmessage.checklocation') . $startcount . '.  ',
                        ];
                        return response()->json(['status' => 'E', 'message' => $error_array]);
                    }
                    if ($master_id == '') {
                       
                        $errorcount++;
                        $error_array[] = [
                            trans('returnmessage.checkfestival') . $startcount . '.  ',
                        ];
                        return response()->json(['status' => 'E', 'message' => $error_array]);
                    }

                    if (!$date) {
                        $holidayinsertcount++;
                        $date = HrHolidayList::create([
                            'from_date' => $value['Date'],
                            'dayname' => $value['Day'],
                            'master_id' => $master_id->id,
                            'site_id' => $site_id->id,
                        ]);
                    }
$startcount++;
                }
                if ($errorcount == 0) {
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.uploaded_successfully') . ' (' . $holidayinsertcount . ' records inserted)']);} else {
                    return response()->json(['status' => 'E', 'message' => $error_array]);
                }
            } else {
                return response()->json(['status' => 'E', 'message' => $error_array]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}
