<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('user_types', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->string('user_type')->unique(); // Admin, Student
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('up_mail')->unique();
            $table->string('password');
            $table->enum('user_status', ['Active', 'Inactive'])->default('Active');
            $table->foreignId('user_type_id')
                  ->constrained('user_types')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });

        Schema::create('boardgames', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->string('title');
            $table->string('publisher')->nullable();
            $table->string('genre')->nullable();
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->string('copy_label')->unique();
            $table->enum('availability_status', ['Available', 'Borrowed', 'Lost'])->default('Available');
            $table->foreignId('boardgame_id')
                  ->constrained('boardgames')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
        
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->enum('approval_status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->date('borrow_date');
            $table->date('return_date')->nullable();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
            $table->foreignId('inventory_id')
                  ->constrained('inventories')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('boardgames');
        Schema::dropIfExists('users');
        Schema::dropIfExists('user_types');

    }
};
