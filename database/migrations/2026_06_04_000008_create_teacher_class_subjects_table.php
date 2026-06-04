<?php
Schema::create('teacher_class_subjects', function (Blueprint $table) {
$table->id();$table->foreignId('subject_id')->constrained('subjects');
$table->foreignId('class_id')->constrained('classes');
$table->foreignId('teacher_id')->constrained('teachers');$table->timestamps();
});