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
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // Foreign Key to link the task to the authenticated user. Cascade delete ensures tasks are removed if the user is deleted.
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->comment('ID of the user who created the task');
            
            $table->string('title', 255)->comment('The title of the task');
            $table->text('description')->nullable()->comment('Detailed description of the task');
            
            // Status using enum for defined states, default is 'pending'
            $table->enum('status', ['pending', 'in-progress', 'completed'])->default('pending')->comment('Current status of the task');
            
            $table->timestamp('due_date')->nullable()->comment('Deadline for the task');
            
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
