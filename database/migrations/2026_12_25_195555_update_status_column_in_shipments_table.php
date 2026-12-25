<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateStatusColumnInShipmentsTable extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE shipments MODIFY status VARCHAR(20) NOT NULL");

        DB::table('shipments')
            ->where('status', 'pending')
            ->update(['status' => 'unassigned']);

        DB::table('shipments')
            ->where('status', 'shipped')
            ->update(['status' => 'in_progress']);

        DB::table('shipments')
            ->where('status', 'delivered')
            ->update(['status' => 'completed']);

        DB::statement("
            ALTER TABLE shipments
            MODIFY status ENUM(
                'in_progress',
                'unassigned',
                'completed',
                'problem'
            ) NOT NULL
        ");
    }

    public function down()
    {
        DB::statement("ALTER TABLE shipments MODIFY status VARCHAR(20) NOT NULL");

        DB::table('shipments')
            ->where('status', 'unassigned')
            ->update(['status' => 'pending']);

        DB::table('shipments')
            ->where('status', 'in_progress')
            ->update(['status' => 'shipped']);

        DB::table('shipments')
            ->where('status', 'completed')
            ->update(['status' => 'delivered']);

        DB::table('shipments')
            ->where('status', 'problem')
            ->update(['status' => 'pending']);

        DB::statement("ALTER TABLE shipments MODIFY status VARCHAR(10) NOT NULL");
    }
}