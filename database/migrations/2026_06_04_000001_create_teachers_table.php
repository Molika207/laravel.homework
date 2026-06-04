<?php
Schema::create('teachers', function (Blueprint $table) {
$table->id();$table->string('first_name');$table->string('last_name');
$table->string('email')->unique();$table->string('phone');
$table->string('profile')->nullable();$table->string('password');$table->timestamps();
});