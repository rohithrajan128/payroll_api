<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FinancialYear;

class FinancialYearApiController extends Controller
{
    public function index(){
        try{
            $financial_year=FinancialYear::get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'financial_year' => $financial_year]);
        }
        catch(Exception $e){
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
}
