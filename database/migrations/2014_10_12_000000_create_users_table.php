<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('salutation', 10)->comment('Salutation');
            $table->string('name', 100)->comment('User first name');
            $table->string('lastname', 100)->comment('User last name');
            $table->string('gender', 10)->comment('Gender of the user');
            $table->date('dob')->comment('Date of Birth')->nullable();
            $table->string('email', 100)->comment('User Email ID')->unique();
            $table->string('password', 250)->comment('Password')->nullable();
            $table->string('mobile', 25)->comment('Mobile number')->nullable();
            $table->string('phone', 15)->comment('Phone number')->nullable();
            $table->string('address', 250)->comment('User address')->nullable();
            $table->string('country', 100)->comment('Name of the Country')->nullable();
            $table->string('state', 100)->comment('Name of the State')->nullable();
            $table->string('city', 100)->comment('Name of the City')->nullable();
            $table->string('postcode', 100)->comment('Area Postcode')->nullable();
            $table->string('description', 500)->comment('Description if any for the user')->nullable();
            $table->string('image_url', 200)->comment('Image Url')->nullable();
            $table->dateTime('last_login')->comment('Last login date and time')->nullable();
            $table->integer('role_id')->comment('User role');
            $table->integer('status')->default(1)->comment('Status if the record is active');
            $table->rememberToken()->comment('Token Generated')->nullable();
            $table->timestamp('email_verified_at')->comment('Email verification date and time')->nullable();
            $table->string('otp', 100)->comment('Generated otp for recover password')->nullable();
            $table->dateTime('otp_valid_until')->comment('Generated otp expire date and time')->nullable();
            $table->integer('is_otp_validated')->default(1)->comment('Is the OTP Validated?');
            $table->string('slug', 1000)->comment('Uniquely generated slug');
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
        Schema::dropIfExists('users');
    }
}
