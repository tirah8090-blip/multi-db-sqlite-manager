<?php

return [
    'table' => 'enrollments',
    'columns' => function ($table) {
        $table->id();
        $table->foreignId('student_id')->constrained();
        $table->foreignId('course_id')->constrained();
        $table->string('grade')->nullable();
        $table->string('status')->default('enrolled');
        $table->timestamps();
    },
];
