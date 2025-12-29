<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
        {
            DB::statement("
                ALTER TABLE borrowings 
                MODIFY approval_status 
                ENUM('Pending', 'Approved', 'Rejected', 'Returned') 
                DEFAULT 'Pending'
            ");
        }

        public function down()
        {
            DB::statement("
                ALTER TABLE borrowings 
                MODIFY approval_status 
                ENUM('Pending', 'Approved', 'Rejected') 
                DEFAULT 'Pending'
            ");
        }
};
