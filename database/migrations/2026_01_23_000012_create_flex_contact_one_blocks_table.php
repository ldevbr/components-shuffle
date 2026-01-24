<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flex_contact_one_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('heading');
            $table->text('description')->nullable();
            $table->string('name_placeholder')->default('Your name');
            $table->string('email_placeholder')->default('Your email');
            $table->string('message_placeholder')->default('Your message');
            $table->string('button_text')->default('Send Message');
            $table->string('button_url')->default('#');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flex_contact_one_blocks');
    }
};
