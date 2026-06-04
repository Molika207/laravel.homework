<?php
Schema::create('subjects', function (Blueprint $table) {
$table->id();$table->string('name');$table->string('description')->nullable();$table->timestamps();
});