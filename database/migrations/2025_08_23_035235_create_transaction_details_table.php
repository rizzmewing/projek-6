<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->integer('qty')->default(1);
            $table->decimal('harga', 12, 2); // harga per item saat transaksi
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('transaction_details');
    }
};
