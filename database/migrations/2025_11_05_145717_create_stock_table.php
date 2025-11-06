<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('stock', function (Blueprint $table) {
$table->id();
$table->foreignId('product_id')->constrained()->onDelete('cascade');
$table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
$table->integer('quantity')->default(0);
$table->timestamp('expires_at')->nullable();
$table->timestamps();
$table->softDeletes();
$table->unique(['product_id','warehouse_id','expires_at'], 'stock_unique');
});
}


public function down()
{
Schema::dropIfExists('stock');
}
};