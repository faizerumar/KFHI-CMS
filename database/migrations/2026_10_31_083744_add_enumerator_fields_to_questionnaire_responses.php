<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questionnaire_responses', function (Blueprint $table) {
            $table->unsignedBigInteger('child_id')->nullable()->change();
            $table->unsignedBigInteger('submitted_by')->nullable()->change();

            $table->string('enumerator_name')->nullable()->after('submitted_by');
            $table->string('enumerator_phone', 30)->nullable()->after('enumerator_name');
            $table->foreignId('enumerator_invite_id')->nullable()->after('enumerator_phone')
                ->constrained('enumerator_invites')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('questionnaire_responses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('enumerator_invite_id');
            $table->dropColumn(['enumerator_name', 'enumerator_phone']);
        });
    }
};