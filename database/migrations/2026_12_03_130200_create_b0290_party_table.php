<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0290_party', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('chart_no');
            $table->unsignedInteger('visit_count')->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->string('account_name');
            $table->string('contact_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0290_party');
    }
};
