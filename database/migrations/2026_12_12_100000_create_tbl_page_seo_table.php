<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-page SEO overrides for myitronline.com (Title, Meta Description, H1),
 * edited by the Digital team in the admin panel and read live by the website.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::create('tbl_page_seo', function (Blueprint $table) {
            $table->id();
            // Path on myitronline.com, e.g. "/", "/about-us", "/services/e-filing-services"
            $table->string('page_path', 255)->unique();
            $table->string('page_name', 150)->nullable();
            $table->string('meta_title', 255)->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('h1', 255)->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbl_page_seo');
    }
};
