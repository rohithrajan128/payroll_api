<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrCalendarConfigurationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_calendar_configuration', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Unique id For calendar configaration');
            $table->bigInteger('org_id')->unsigned()->comment('Site id for configuration')->nullable();
            $table->string('week_start',100)->comment('Start Day Of Week')->nullable();
            $table->string('work_week_start',100)->comment('Start Day of work')->nullable();
            $table->string('work_week_end',100)->comment('End Day of work')->nullable();
            $table->string('year_type',1)->comment('Type of Year')->nullable();
            $table->string('timesheet_frequency',10)->comment('Frequency for timesheet in calender configuration')->nullable();
            $table->integer('leave_accumulation_frequency')->nullable()->comment('Leave accumulation frequency');
            $table->string('aggregate_leave',10)->comment('aggregate leave of hr calender configaration')->nullable();
            $table->string('type',1)->comment('type of hr calender configaration')->nullable();
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hr_calendar_configuration');
    }
}
