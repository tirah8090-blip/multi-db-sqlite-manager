<?php

return [
    'table' => 'students',
    'columns' => function ($table) {
        $table->id();
        $table->string('student_id')->unique();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->unique();
        $table->string('gender');
        $table->string('phone')->nullable();
        $table->text('address')->nullable();
        $table->foreignId('program_study_id')->constrained();
        $table->foreignId('academic_year_id')->constrained();
        $table->timestamps();
    },
];
