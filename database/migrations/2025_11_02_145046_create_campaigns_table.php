<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
public function up(): void
{
Schema::create('campaigns', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('title');
    $table->text('description');
    $table->string('image')->nullable();
    $table->decimal('target_amount', 15, 2)->default(0);
    $table->decimal('collected_amount', 15, 2)->default(0);
    $table->date('end_date')->nullable();
    $table->timestamps();
});

}


public function down(): void
{
Schema::dropIfExists('campaigns');
}
};