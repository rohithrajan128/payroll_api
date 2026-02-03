<?php

namespace App\Console\Commands;

use App\Models\FinancialYear;
use App\Models\SystemParameters;
use Carbon\Carbon;
use DateTime;
use Illuminate\Console\Command;
use Log;

class ScheduleFinancialYear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'financialyear:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Financial year will be updated after a year';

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

            $sys_fin_start_day = SystemParameters::where('parameter_name', 'FIN_START_DAY_MONTH')->first();
            $sys_fin_end_day = SystemParameters::where('parameter_name', 'FIN_END_DAY_MONTH')->first();
            $start_date_financial_year = (new DateTime($sys_fin_start_day->parameter_value . '-' . Carbon::now()))->format('Y-m-d');
            $end_date_financial_year = (new DateTime($sys_fin_end_day->parameter_value . '-' . Carbon::now()->addYears(1)))->format('Y-m-d');
            $financial_year = FinancialYear::first();
            $financial_year_data = "";
            if ($financial_year) {

                $current_date = strtolower((new DateTime(Carbon::now()))->format('d-F'));

                $sys_end_date_lower_case = strtolower((new DateTime($start_date_financial_year))->format('d-F'));

                if ($current_date == $sys_end_date_lower_case) {

                    $present_year = Carbon::now()->year;
                    $next_year = Carbon::now()->addYears(1)->year;

                    $financial_year_data = FinancialYear::create([
                        'financial_year' => $present_year . '-' . $next_year,
                        'start_date' => $start_date_financial_year,
                        'end_date' => $end_date_financial_year,
                        'current_fiscal' => 1]);
                    $previous_year = Carbon::now()->subYear()->year;
                    $update_previous_year = FinancialYear::where('financial_year', $previous_year . '-' . $present_year)->update(['current_fiscal' => 0]);
                }
            } else {
                $present_year = Carbon::now()->year;
                $next_year = Carbon::now()->addYears(1)->year;
                $financial_year_data = FinancialYear::create([
                    'financial_year' => $present_year . '-' . $next_year,
                    'start_date' => $start_date_financial_year,
                    'end_date' => $end_date_financial_year,
                    'current_fiscal' => 1]);

            }
        } catch (Exception $e) {
            return response(['error' => $e->getMessage()]);
        }
        echo "Output Data will be" . ' ' . $financial_year_data;

    }
}
