<?php

use App\Models\Category;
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->enum('category_name', ['kreatív/kézműves', 'zene', 'tánc', 'kirándulás', 'mozgás', 'intenzív sport', 'kultúra', 'oktatás']);
            $table->timestamps();
        });
        Category::create(['category_name'=> 'kreatív/kézműves']);
        Category::create(['category_name'=> 'zene']);
        Category::create(['category_name'=> 'tánc']);
        Category::create(['category_name'=> 'kirándulás']);
        Category::create(['category_name'=> 'mozgás']);
        Category::create(['category_name'=> 'intenzív sport']);
        Category::create(['category_name'=> 'kultúra']);
        Category::create(['category_name'=> 'oktatás']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
