<?php

use Illuminate\Database\Migrations\Migration;

class TruncateLeadFollowupDocTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('lead_followup')->truncate();
        DB::table('lead_documents')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
