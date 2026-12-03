<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0461_record', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->string('bill_to');
            $table->date('due_on')->nullable();
            $table->string('reference_code');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0461_record');
    }
};
