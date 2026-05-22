<?php

use App\Models\Event;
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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories', 'id')->onDelete('cascade');
            $table->string('event_name', 20);
            $table->text('description');
            $table->date('date');
            $table->integer('participants');
            $table->integer('price');
            $table->string('imgUrl', 255)->default('koncert.jpg');
            $table->timestamps();
        });

        Event::create(['category_id'=> 2,'event_name'=>'Edda koncert', 'description'=>'Nyári szabadtéri koncert', 'date'=>'206-05-22' ,'participants'=> 5,'price'=> 5000, 'imgUrl' => 'koncert.jpg']);
        Event::create(['category_id'=> 7,'event_name'=>'Kiállítás', 'description'=>'Kortárs művészeti kiállítás', 'date'=>'2026-05-22' , 'participants'=> 1,'price'=> 3000, 'imgUrl' => 'kiallitas.jpg']);
        Event::create(['category_id'=> 7,'event_name'=>'Színház', 'description'=>'Klasszikus dráma előadás', 'date'=>'2026-05-22' , 'participants'=> 4,'price'=> 4500, 'imgUrl' => 'szinhaz.jpg']);
        Event::create(['category_id'=>1,'event_name'=>'Workshop', 'description'=>'Webdesign workshop', 'date'=>'2026-05-22' , 'participants'=> 3,'price'=> 6000, 'imgUrl' => 'workshop.jpg']);

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
