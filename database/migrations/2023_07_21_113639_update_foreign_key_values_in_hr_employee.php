<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateForeignKeyValuesInHrEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hr_employee', function (Blueprint $table) {
            // Find rows in table1 with invalid new_foreign_key_column values
            $invalidRows = DB::table('hr_employee')
                ->leftJoin('hr_emp_designation', 'hr_employee.designation_id', '=', 'hr_emp_designation.id')
                ->whereNull('hr_emp_designation.id')
                ->get(['hr_employee.id']);

            // Update the new_foreign_key_column to NULL for invalid rows
            foreach ($invalidRows as $row) {
                DB::table('hr_employee')
                    ->where('id', $row->id)
                    ->update(['designation_id' => null]);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hr_employee', function (Blueprint $table) {
            //
        });
    }
}
