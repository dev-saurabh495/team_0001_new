
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {

            $table->engine = 'InnoDB';

            $table->id();

            $table->string('title', 150)->nullable();

            $table->string('image_path', 255);

            $table->string('alt_text', 255)->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // Optimized index for active gallery display
            $table->index(
                ['is_active', 'sort_order', 'id'],
                'galleries_active_sort_idx'
            );

            // Useful for date-based admin filtering
            $table->index('created_at', 'galleries_created_at_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
