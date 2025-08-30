<?php namespace Visdat\PageBuilder\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

/**
 * Creates the tables required by the Visdat PageBuilder plugin.
 *
 * This migration defines a single table used to store landing page records
 * along with their JSON‑encoded GridStack layout definitions.
 */
class CreateTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visdat_pagebuilder_pages', function ($table) {
            $table->increments('id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('layout_json')->nullable(); // JSON layout definition
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('visdat_pagebuilder_pages');
    }
}