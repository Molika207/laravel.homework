<?php
Schema::create('student_classes', function (Blueprint $table) {
$table->id();$table->foreignId('class_id')->constrained('classes');
$table->foreignId('student_id')->constrained('students');$table->timestamps();
});