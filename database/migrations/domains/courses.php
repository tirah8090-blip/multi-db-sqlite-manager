<?php

return [
    'table' => 'courses',
    'columns' => function ($table) {
        $table->id();
        $table->string('course_id')->unique();
        $table->string('name');
        $table->integer('credits');
        $table->foreignId('program_study_id')->constrained();
        $table->foreignId('dosen_id')->constrained();
        $table->timestamps();
    },
];
