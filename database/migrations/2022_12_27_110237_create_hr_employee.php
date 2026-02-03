<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_employee', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Primary key');
            $table->string('salutation', 10)->comment('Salutation')->nullable();
            $table->string('firstname', 100)->comment('User first name')->nullable();
            $table->string('middlename', 500)->comment('User middle name')->nullable();
            $table->string('lastname', 500)->comment('User last name')->nullable();
            $table->string('gender', 10)->comment('Gender of the user')->nullable();
            $table->date('dob')->comment('Date of Birth')->nullable();
            $table->string('profile_pic', 200)->comment('Image Url')->nullable();
            $table->string('mimetype', 255)->comment('Mime Type')->nullable();
            $table->string('filename', 255)->comment('File Name')->nullable();
            $table->string('empno', 100)->comment('Empno for employee')->nullable();
            $table->string('title', 500)->comment('Title for employee')->nullable();
            $table->string('father_name', 100)->comment('Employee Father Name')->nullable();
            $table->bigInteger('org_id')->nullable()->unsigned()->comment('organisation_id')->nullable();
            $table->bigInteger('designation_id')->unsigned()->comment('Designation Id for employee')->nullable();
            $table->bigInteger('nationality_id')->unsigned()->comment('Nationality Id for employee')->nullable();
            $table->bigInteger('religion_id')->unsigned()->comment('Religion id for employee')->nullable();
            $table->string('caste', 50)->comment('Caste of an  employee')->nullable();
            $table->bigInteger('caste_id')->unsigned()->comment('Caste Id for an employee')->nullable();
            $table->string('region', 50)->comment('Region for employee')->nullable();
            $table->bigInteger('maritalstatus_id')->unsigned()->comment('Marital Status id for employee')->nullable();
            $table->bigInteger('blood_group')->unsigned()->comment('Blood group of an employee')->nullable();
            $table->string('height', 20)->comment('Height of an employee')->nullable();
            $table->string('weight', 20)->comment('Weight of an employee')->nullable();
            $table->string('identity_mark', 200)->comment('Identity Mark of an employee')->nullable();
            $table->longText('disability')->comment('Disability of an employee')->nullable();
            $table->bigInteger('passport_status')->unsigned()->comment('Passport Status of an employee')->nullable();
            $table->string('driver_status')->default('Y')->comment('Status for driver')->nullable();
            $table->bigInteger('travel_status')->unsigned()->comment('Travel Status of an empoyee')->nullable();
            $table->string('office_ref_num', 25)->comment('Office Rf Number')->nullable();
            $table->integer('modifiable')->comment('Is this for employee modifiable?.')->nullable();
            $table->integer('deleted')->comment('Is this for employee deleted?.')->nullable();
            $table->string('attribute1')->comment('Attribute1 for employee')->nullable();
            $table->string('attribute2')->comment('Attribute2 for employee')->nullable();
            $table->string('attribute3')->comment('Attribute3 for employee')->nullable();
            $table->string('attribute4')->comment('Attribute4 for employee')->nullable();
            $table->string('attribute5')->comment('Attribute5 for employee')->nullable();
            $table->string('source', 100)->comment('Source for employee')->nullable();
            $table->bigInteger('emp_type')->unsigned()->comment('Emptype for employee')->nullable();
            $table->date('status_date')->comment('Status date')->nullable();
            $table->date('Joining_date')->comment('Joiningdate for employee')->nullable();
            $table->date('relieving_date')->comment('Relieving date employee')->nullable();
            $table->string('emp_no_gen_type')->comment('Empno gen type for employee')->nullable();
            $table->bigInteger('division_id')->unsigned()->comment('Divisionid for employee')->nullable();
            $table->date('effective_date')->comment('Effective date of an employee')->nullable();
            $table->string('emp_status', 255)->comment('Employee Status Such as Probation,Trainee,Contract,Permanent etc')->nullable();
            $table->string('social_id', 50)->comment('Socila Id of an employee')->nullable();
            $table->bigInteger('role_id')->unsigned()->comment('Employee role')->nullable();
            $table->bigInteger('user_level')->comment('Level of the user')->nullable();
            $table->longText('professional_summary')->comment('Professional summary')->nullable();
            $table->date('end_of_probation')->comment('End of probation of an employee')->nullable();
            $table->string('level_id', 50)->comment('Level id')->nullable();
            $table->string('new_user_flag', 50)->comment('Is employee first time login or not')->nullable();
            $table->string('leave_calc_year_flag', 5)->comment('Leave calculation is daily for 1 year. change flag after one year')->nullable();
            $table->date('date_of_resignation')->comment('Date of resignation')->nullable();
            $table->date('date_of_exit_interview')->comment('Date of exit interview')->nullable();
            $table->string('date_of_exit_int_flag', 2)->comment('Date of exit interview flag')->nullable();
            $table->longText('exit_int_remarks')->comment('Remarks of exit interview')->nullable();
            $table->date('date_of_settlement')->comment('Settlement date')->nullable();
            $table->string('mode_of_transfer', 300)->comment('Mode of Transfer')->nullable();
            $table->string('transfer_reference', 1000)->comment('Transfer Reference')->nullable();
            $table->string('settlement_amount', 300)->comment('Settlement amount')->nullable();
            $table->string('settlement_doc', 500)->comment('Settlement Doc')->nullable();
            $table->string('settlement_mimetype', 1000)->comment('Settlement Mime Type')->nullable();
            $table->string('settlement_filename', 2000)->comment('Settlement File Name')->nullable();
            $table->bigInteger('resigning_reason')->unsigned()->comment('Reason for Resigning')->nullable();
            $table->string('enable_exit_interview_flag', 2)->comment('Exit interview enable')->nullable();
            $table->integer('relieve_earned_leave_no')->comment('Relieve earned leave')->nullable();
            $table->string('site_id', 200)->comment('Site iD')->nullable();
            $table->integer('unique_account_no')->comment('Account id')->nullable();
            $table->string('provident_fund', 50)->comment('Provident Fund')->nullable();
            $table->string('enable_exit_button', 1)->comment('Exit Button')->nullable();
            $table->integer('esic')->comment('Esic')->nullable();
            $table->string('update_empno', 2)->comment('updated employee number')->nullable();
            $table->string('old_empno', 300)->comment('Old employee number')->nullable();
            $table->string('noc_comments', 250)->comment('Noc commenets')->nullable();
            $table->string('slug', 1000)->comment('Uniquely generated slug');
            $table->string('api_token', 1000)->comment('Api token')->nullable();
            $table->integer('status')->comment('Status of an employee')->nullable();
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
        Schema::dropIfExists('hr_employee');
    }
}
