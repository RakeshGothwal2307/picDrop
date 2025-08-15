<?php

use App\Models\MailSetting;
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
        Schema::create('mail_settings', function (Blueprint $table) {
            $table->id();
            $table->string('mail_transport');
            $table->string('mail_host');
            $table->string('mail_port');
            $table->string('mail_username');
            $table->string('mail_password');
            $table->string('mail_encryption');
            $table->string('mail_from');
            $table->timestamps();
        });

        MailSetting::create([
            'mail_transport'            => 'smtp',
            'mail_host'                 => 'smtp.mailtrap.io',
            'mail_port'                 => '2525',
            'mail_username'             => 'ed3caa94a48fd1',
            'mail_password'             => 'baf29d92154c72',
            'mail_encryption'           => 'tls',
            'mail_from'                 => 'info@admin.com',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_settings');
    }
};
