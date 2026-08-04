<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Knowledge と Tag の中間テーブル。
     * KnowledgeController は syncWithoutDetaching / sync で更新するため、
     * 同じ組み合わせが重複しないよう一意制約を付ける。
     */
    public function up(): void
    {
        Schema::create('knowledge_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_id')->constrained('knowledge')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();

            $table->unique(['knowledge_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_tag');
    }
};
