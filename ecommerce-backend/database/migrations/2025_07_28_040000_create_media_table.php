<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('type')->nullable(); // image, video, file
            $table->string('alt')->nullable();
            $table->string('title')->nullable();
            $table->timestamps();
        });
        // Bảng liên kết đa hình
        Schema::create('mediaables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->onDelete('cascade');
            $table->unsignedBigInteger('mediaable_id');
            $table->string('mediaable_type');
            $table->string('field')->nullable(); // thumbnail, gallery, avatar, ...
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('mediaables');
        Schema::dropIfExists('media');
    }
};
