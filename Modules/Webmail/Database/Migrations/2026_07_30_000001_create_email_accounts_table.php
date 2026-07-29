<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            
            // SMTP Settings
            $table->string('smtp_host');
            $table->integer('smtp_port')->default(587);
            $table->string('smtp_encryption')->default('tls'); // tls, ssl, none
            $table->string('smtp_username');
            $table->text('smtp_password'); // encrypted
            
            // Incoming Mail Settings (IMAP / POP3)
            $table->string('protocol')->default('imap'); // imap, pop3
            $table->string('incoming_host');
            $table->integer('incoming_port')->default(993);
            $table->string('incoming_encryption')->default('ssl'); // ssl, tls, none
            $table->string('incoming_username');
            $table->text('incoming_password'); // encrypted
            
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_accounts');
    }
};
