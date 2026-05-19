<?php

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
    Schema::create('shipments', function (Blueprint $table) {
        $table->id();
        $table->string('customer_code');          // 取引先コード (例: 0217)
        $table->string('customer_name');          // 取引先名称 (例: 三桜工業（株）)
        $table->date('delivery_date');             // 納入指示日
        $table->string('delivery_time')->nullable(); // 納入時間 (例: 07:00 ※最初は文字列で扱いやすくします)
        $table->string('part_number');            // 部品番号 (例: 45742FN010)
        $table->string('part_name');              // 部品名称 (例: PIPE AY INV PUMP IN)
        $table->integer('quantity');               // 納入数
        $table->integer('snp')->nullable();        // 出荷梱包数
        $table->string('status')->default('準備中'); // ステータス (準備中, 配送中, 完了)
        $table->timestamps();                      // 登録日時・更新日時
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
