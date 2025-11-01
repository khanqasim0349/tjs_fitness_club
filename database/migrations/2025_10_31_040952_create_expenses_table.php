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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // e.g. "Equipment", "Rent", "Salaries"
            $table->string('name'); // e.g. "New Dumbbells", "Gym Rent October"
            $table->decimal('amount', 10, 2);
            $table->string('added_by')->nullable(); // staff/admin name
            $table->date('expense_date')->default(now());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
