<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'code')) {
                $table->string('code')->nullable()->unique();
            }
            if (! Schema::hasColumn('orders', 'buyer_id')) {
                $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            }
            if (! Schema::hasColumn('orders', 'partner_id')) {
                $table->foreignId('partner_id')->constrained('users')->cascadeOnDelete();
            }
            if (! Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('diproses')->index();
            }
            if (! Schema::hasColumn('orders', 'subtotal')) {
                $table->unsignedBigInteger('subtotal')->default(0);
            }
            if (! Schema::hasColumn('orders', 'note')) {
                $table->text('note')->nullable();
            }
            if (! Schema::hasColumn('orders', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'cancelled_by')) {
                $table->string('cancelled_by')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['code', 'status', 'subtotal', 'note', 'cancelled_at', 'cancelled_by']);
        });
    }
};
