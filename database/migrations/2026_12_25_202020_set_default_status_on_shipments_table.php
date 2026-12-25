<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class SetDefaultStatusOnShipmentsTable extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE shipments
            ALTER COLUMN status SET DEFAULT 'unassigned'
        ");
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE shipments
            ALTER COLUMN status DROP DEFAULT
        ");
    }
}