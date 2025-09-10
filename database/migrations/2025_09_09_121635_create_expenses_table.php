<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->decimal('amount',12,2);
            $table->text('description')->nullable();
            $table->string('attachment')->nullable();
            $table->date('spent_at');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('expenses');
    }
};
