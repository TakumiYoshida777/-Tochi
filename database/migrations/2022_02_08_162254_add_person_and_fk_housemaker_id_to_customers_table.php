<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPersonAndFkHousemakerIdToCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('housemaker_id')->nullable()->after('company_users_id');
            $table->string('person_in_charge_text', 100)->nullable()->after('password');

            $table->foreign('housemaker_id')->references('id')->on('companies')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['housemaker_id']);
            $table->dropColumn('housemaker_id');
            $table->dropColumn('person_in_charge_text');
        });
    }
}
