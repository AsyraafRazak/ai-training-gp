<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('query_logs', function (Blueprint $table) {
            $table->id();
            $table->text('user_query');
            $table->text('response')->nullable();
            $table->enum('response_type', ['database', 'ai', 'no_match'])->default('no_match');
            $table->enum('language', ['en', 'ms'])->default('en');
            $table->foreignId('faq_id')->nullable()->constrained('f_a_q_s')->nullOnDelete();
            $table->string('session_id')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            
            $table->index(['response_type', 'language']);
            $table->index(['session_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('query_logs');
    }
};
