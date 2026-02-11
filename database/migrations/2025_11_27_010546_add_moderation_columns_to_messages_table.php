<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModerationColumnsToMessagesTable extends Migration
{
    public function up()
    {
        Schema::table('messages', function (Blueprint $table) {
            // Ajouter les colonnes de modération si elles n'existent pas
            if (!Schema::hasColumn('messages', 'is_suspicious')) {
                $table->boolean('is_suspicious')->default(false)->after('is_read');
            }
            if (!Schema::hasColumn('messages', 'suspicious_keywords')) {
                $table->text('suspicious_keywords')->nullable()->after('is_suspicious');
            }
            if (!Schema::hasColumn('messages', 'moderation_status')) {
                $table->enum('moderation_status', ['pending', 'approved', 'rejected'])->default('pending')->after('suspicious_keywords');
            }
            if (!Schema::hasColumn('messages', 'moderator_id')) {
                $table->foreignId('moderator_id')->nullable()->constrained('users')->after('moderation_status');
            }
            if (!Schema::hasColumn('messages', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('moderator_id');
            }
        });
    }

    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn([
                'is_suspicious',
                'suspicious_keywords', 
                'moderation_status',
                'moderator_id',
                'moderated_at'
            ]);
        });
    }
}