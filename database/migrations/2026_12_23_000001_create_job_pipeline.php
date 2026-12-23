<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('company', 160);
            $table->string('location', 160)->nullable();
            $table->string('work_mode', 24);
            $table->string('stage', 24)->index();
            $table->date('follow_up_on')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('job_opportunities'); }
};
