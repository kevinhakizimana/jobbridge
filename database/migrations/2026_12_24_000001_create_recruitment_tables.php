<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('companies', function (Blueprint $t) {
            $t->id(); $t->string('name',160); $t->string('industry',100)->nullable();
            $t->string('location',160)->nullable(); $t->string('description',4000)->nullable(); $t->timestamps();
        });
        Schema::create('candidates', function (Blueprint $t) {
            $t->id(); $t->string('name',160); $t->string('email')->unique();
            $t->string('location',160)->nullable(); $t->text('summary')->nullable(); $t->text('skills')->nullable(); $t->timestamps();
        });
        Schema::create('candidate_cvs', function (Blueprint $t) {
            $t->id(); $t->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $t->string('label',120); $t->text('content'); $t->timestamps();
        });
        Schema::create('job_posts', function (Blueprint $t) {
            $t->id(); $t->foreignId('company_id')->constrained()->restrictOnDelete();
            $t->string('title',160); $t->text('description'); $t->text('requirements')->nullable();
            $t->string('skills',1000)->nullable(); $t->string('location',160); $t->string('work_mode',24);
            $t->string('employment_type',24); $t->string('experience',40)->nullable();
            $t->decimal('salary_min',14,2)->nullable(); $t->decimal('salary_max',14,2)->nullable();
            $t->string('currency',3)->default('USD'); $t->date('deadline')->nullable();
            $t->string('status',24)->default('draft'); $t->timestamps();
        });
        Schema::create('applications', function (Blueprint $t) {
            $t->id(); $t->foreignId('job_post_id')->constrained()->restrictOnDelete();
            $t->foreignId('candidate_id')->constrained()->restrictOnDelete();
            $t->foreignId('candidate_cv_id')->constrained('candidate_cvs')->restrictOnDelete();
            $t->text('cover_letter'); $t->string('status',24)->default('submitted'); $t->timestamps();
            $t->unique(['job_post_id','candidate_id']);
        });
        Schema::create('application_events', function (Blueprint $t) {
            $t->id(); $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->string('action',40); $t->text('note')->nullable(); $t->timestamps();
        });
        Schema::create('interviews', function (Blueprint $t) {
            $t->id(); $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->dateTime('scheduled_at'); $t->string('location',255); $t->string('type',40);
            $t->text('feedback')->nullable(); $t->string('status',24)->default('scheduled'); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['interviews','application_events','applications','job_posts','candidate_cvs','candidates','companies'] as $table) Schema::dropIfExists($table);
    }
};
