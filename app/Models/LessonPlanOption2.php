<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonPlanOption2 extends Model
{
    use HasFactory;

    protected $table = 'lesson_plan_options2';

    protected $fillable = [
        'schid',
        'clsm',
        'ssn',
        'trm',
        'sbj',
        'theme',

        'date',
        'time',
        'duration',

        'topic',
        'sub_topic',

        'learning_objectives',
        'reference_materials',
        'pre_requisite_knowledge',
        'instructional_materials',

        'introduction_teacher_activities',
        'introduction_student_activities',
        'introduction_learning_points',

        'step1_teacher_activities',
        'step1_student_activities',
        'step1_learning_points',

        'step2_teacher_activities',
        'step2_student_activities',
        'step2_learning_points',

        'step3_teacher_activities',
        'step3_student_activities',
        'step3_learning_points',

        'evaluation',
        'conclusion',
        'summary',
        'assignment',
    ];

    protected $casts = [
        'sub_topic' => 'array',
        'learning_objectives' => 'array',
        'reference_materials' => 'array',
        'instructional_materials' => 'array',

        'introduction_teacher_activities' => 'array',
        'introduction_student_activities' => 'array',
        'introduction_learning_points' => 'array',

        'step1_teacher_activities' => 'array',
        'step1_student_activities' => 'array',
        'step1_learning_points' => 'array',

        'step2_teacher_activities' => 'array',
        'step2_student_activities' => 'array',
        'step2_learning_points' => 'array',

        'step3_teacher_activities' => 'array',
        'step3_student_activities' => 'array',
        'step3_learning_points' => 'array',

        'evaluation' => 'array',
        'conclusion' => 'array',
        'summary' => 'array',
        'assignment' => 'array',

        'date' => 'date',
    ];

    public function classData()
    {
        return $this->belongsTo(cls::class, 'clsm', 'id');
    }

    protected $appends = ['clsm_name'];

    public function getClsmNameAttribute()
    {
        return $this->classData
            ? $this->classData->name
            : null;
    }
}
