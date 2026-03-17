<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->decimal('old_salary', 10, 2);
            $table->decimal('new_salary', 10, 2);
            // FIX: changed_at must exist and be indexed — it is used in noSalaryChange filter
            $table->timestamp('changed_at')->useCurrent()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_histories');
    }
};