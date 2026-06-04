<?php
Schema::create('generations', function (Blueprint $table) {
$table->id();$table->string('name');$table->timestamps();
});