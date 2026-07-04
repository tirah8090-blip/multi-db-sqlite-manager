<?php

return [
    'table' => 'dosens',
    'columns' => function ($table) {
        $table->id();
        $table->string('dosen_id')->unique();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->unique();
        $table->string('nidn')->unique();
        $table->string('phone')->nullable();
        $table->text('address')->nullable();
        $table->timestamps();
    },
];
