<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                // allow address and dob to be nullable
                if (Schema::hasColumn('customers', 'address')) {
                    $table->string('address')->nullable()->change();
                }
                if (Schema::hasColumn('customers', 'dob')) {
                    $table->date('dob')->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                if (Schema::hasColumn('customers', 'address')) {
                    $table->string('address')->nullable(false)->change();
                }
                if (Schema::hasColumn('customers', 'dob')) {
                    $table->date('dob')->nullable(false)->change();
                }
            });
        }
    }
};
