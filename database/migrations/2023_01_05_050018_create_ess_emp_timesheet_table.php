<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEssEmpTimesheetTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ess_emp_timesheet', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary Key');
            $table->bigInteger('project_id')->unsigned()->comment('Fk for the project')->nullable();
            $table->date('submitted_date')->comment('Date of submition of Timesheet')->nullable();
            $table->string('task_name',4000)->comment('Name of the Task')->nullable();
            $table->longText('task_desc')->comment('Description of the task')->nullable();
            $table->string('task_status',100)->comment('Status of the task')->nullable();
            $table->integer('no_of_hrs')->comment('Hours to finish the task ')->nullable();
            $table->string('timesheet_status',100)->comment('Statuts of the Timesheet')->nullable();
            $table->longText('emp_comment',4000)->comment('Comments of an Employee')->nullable();
            $table->longText('approver_comment',4000)->comment('Comments of an Approver')->nullable();
            $table->bigInteger('approver_id')->unsigned()->comment('Employee Id of final approver.')->nullable();
            $table->integer('eta_given')->comment('ETA given by the Employee')->nullable();
            $table->integer('eta_taken')->comment('ETA taken by the Employee')->nullable();
            $table->bigInteger('emp_id')->unsigned()->comment('Fk for the HrEmployee')->nullable();
            $table->integer('active')->comment('Status')->nullable();
            $table->string('dependency',200)->comment('Dependency of the Task')->nullable();
            $table->string('dependency_comment',4000)->comment('Comment for the Dependency Task')->nullable();
            $table->bigInteger('bug_id')->unsigned()->comment('Id for the Bug')->nullable();
            $table->integer('parent_id')->comment('Parent Id')->nullable();
            $table->string('bug_details',2000)->comment('Details of the bug')->nullable();
            $table->string('mail_sent',10)->comment('Mail')->nullable();
            $table->integer('submit_for_approval')->comment('Approval submition flag')->nullable();
            $table->integer('comp_off_flag')->comment('Flag for the Comp Off')->nullable();
            $table->integer('created_by')->nullable()->comment('Who created the record');
            $table->integer('updated_by')->nullable()->comment('Who last updated the record');            
            $table->timestamps();
        });
    }
    // emp_id eta_taken eta_given approver_id approver_comment

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ess_emp_timesheet');
    }
}
