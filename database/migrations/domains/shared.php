<?php

return [
    'tables' => [
        [
            'table' => 'program_studies',
            'columns' => function ($table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name');
                $table->timestamps();
            },
        ],
        [
            'table' => 'academic_years',
            'columns' => function ($table) {
                $table->id();
                $table->string('year');
                $table->string('semester');
                $table->boolean('is_active')->default(false);
                $table->timestamps();
            },
        ],
    ],
];
