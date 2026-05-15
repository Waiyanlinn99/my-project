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
        Schema::create('salarys', function (Blueprint $table) {
            $table->id();
            $table->decimal('salary', 8, 2);
            $table->float('payrate');
            $table->float('fine');
            $table->float('payleave');
            $table->float('annualleave');
            $table->float('withoutpaidleave');
            $table->float('overtime');
            $table->decimal('totalsalary', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salarys');
    }
};
