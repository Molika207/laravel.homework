<?php
Schema::create('add_class_to_terms', function (Blueprint $table) {
$table->id();$table->foreignId('term_id')->constrained('terms');
$table->foreignId('class_id')->constrained('classes');$table->timestamps();
});