<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('web_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('footer_text')->nullable();
            $table->string('content')->nullable();
            $table->string('favicon')->nullable();
            $table->string('header_logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('youtube')->nullable();
            $table->string('pinterest')->nullable();
            $table->timestamps();
        });

        Setting::create([
            'web_name' => 'Admin Panel',
            'favicon' => '',
            'header_logo' => '',
            'footer_logo' => '',
            'email' => 'info@admin.com',
            'phone' => '9980099800', 
            'content' => 'Copyright © Admin Panel, All Right Reserved.',
            'footer_text' => 'Copyright © Admin Panel, All Right Reserved.',
            'address' => '123 Street, Jaipur, Rajasthan',
            'facebook' => 'https://www.facebook.com/admin/',
            'instagram' => 'https://www.instagram.com/admin/',
            'linkedin' => 'https://www.linkedin.com/in/admin/',
            'twitter' => 'https://www.twitter.com/in/admin/',
            'youtube' => 'https://www.youtube.com/in/admin/',
            'pinterest' => 'https://www.pinterest.com/in/admin/',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
