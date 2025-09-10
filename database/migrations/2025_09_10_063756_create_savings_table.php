<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('savings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('goal_name',150);
            $table->decimal('target_amount',12,2);
            $table->decimal('current_amount',12,2)->default(0);
            $table->date('deadline')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('savings');
    }
};
