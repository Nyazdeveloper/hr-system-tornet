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
    Schema::create('employee_logs', function (Blueprint $table) {
        $table->id();
        $table->string('action'); // created, updated, deleted
        $table->string('entity')->default('employee');
        $table->unsignedBigInteger('entity_id')->nullable();
        $table->json('changes')->nullable();
        $table->unsignedBigInteger('performed_by')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_logs');
    }
};
