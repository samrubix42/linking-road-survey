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
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('interviewer_name', 100)->nullable();
            $table->string('survey_language', 5)->default('en');
            $table->date('survey_date')->index();

            $table->string('business_name', 160);
            $table->string('owner_name', 120);
            $table->string('owner_mobile', 15)->index();
            $table->string('business_category', 40)->index();
            $table->string('q6_track', 20)->default('product');
            $table->string('city', 50)->index();
            $table->string('hub_area', 150);
            $table->boolean('eligible_decision_maker')->default(true);

            $table->json('q1_channels');
            $table->string('q1_primary', 40)->nullable();
            $table->string('q2_last_posted', 30);
            $table->json('q2_challenges');
            $table->string('q3_spend', 30);
            $table->string('q4_enquiry', 30);
            $table->string('q5_handoff', 30);
            $table->json('q6_pain_points');
            $table->json('q7_top_features');
            $table->string('q8_status', 20);
            $table->string('q8_tool_name', 120)->nullable();
            $table->string('q8_gap', 400)->nullable();
            $table->string('q9_wtp', 30);
            $table->string('q10_beta', 20)->index();
            $table->boolean('beta_whatsapp_consent')->default(false);
            $table->string('beta_whatsapp_number', 15)->nullable();

            $table->unsignedTinyInteger('warmth_score')->default(3);
            $table->text('customer_quote')->nullable();
            $table->string('proof_photo_path')->nullable();
            $table->decimal('gps_lat', 10, 7)->nullable();
            $table->decimal('gps_lng', 10, 7)->nullable();
            $table->decimal('gps_accuracy', 8, 2)->nullable();

            $table->string('follow_up_status', 30)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->unsignedInteger('edit_count')->default(0);
            $table->timestamp('last_edited_at')->nullable();
            $table->string('submitted_ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('survey_response_edits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_response_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->json('changes');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_response_edits');
        Schema::dropIfExists('survey_responses');
    }
};
