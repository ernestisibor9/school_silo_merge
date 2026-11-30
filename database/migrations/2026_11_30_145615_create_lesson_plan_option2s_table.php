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
        Schema::create('lesson_plan_option2s', function (Blueprint $table) {
            $table->id();

            // Basic information
            $table->string('schid');
            $table->string('clsm');
            $table->string('ssn');
            $table->string('trm');
            $table->string('sbj');
            $table->string('theme')->nullable();

            // Lesson information
            $table->date('date');
            $table->time('time')->nullable();
            $table->string('duration')->nullable();

            // Lesson content
            $table->string('topic');
            $table->json('sub_topic')->nullable();

            // Learning objectives and materials
            $table->json('learning_objectives')->nullable();
            $table->json('reference_materials')->nullable();
            $table->text('pre_requisite_knowledge')->nullable();
            $table->json('instructional_materials')->nullable();

            // Introduction
            $table->json('introduction_teacher_activities')->nullable();
            $table->json('introduction_student_activities')->nullable();
            $table->json('introduction_learning_points')->nullable();

            // Step I
            $table->json('step1_teacher_activities')->nullable();
            $table->json('step1_student_activities')->nullable();
            $table->json('step1_learning_points')->nullable();

            // Step II
            $table->json('step2_teacher_activities')->nullable();
            $table->json('step2_student_activities')->nullable();
            $table->json('step2_learning_points')->nullable();

            // Step III
            $table->json('step3_teacher_activities')->nullable();
            $table->json('step3_student_activities')->nullable();
            $table->json('step3_learning_points')->nullable();

            // Evaluation and closing
            $table->json('evaluation')->nullable();
            $table->json('conclusion')->nullable();
            $table->json('summary')->nullable();
            $table->json('assignment')->nullable();

            $table->timestamps();

            // Lookup index
            $table->index(
                ['schid', 'clsm', 'date'],
                'lesson_plan_options2_lookup_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_plan_option2s');
    }
};
