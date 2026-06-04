<?php
Schema::create('terms', function (Blueprint $table) {
$table->id();$table->string('name');
$table->foreignId('generation_id')->constrained('generations');
$table->timestamps();
});