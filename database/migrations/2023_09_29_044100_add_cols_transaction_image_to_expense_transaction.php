<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsTransactionImageToExpenseTransaction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expense_transaction', function (Blueprint $table) {
            $table->Json('json_image')->comment('Store Multiple image')->nullable()->after('transactions_image');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expense_transaction', function (Blueprint $table) {
            //
        });
    }
}
