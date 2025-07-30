<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'quantity')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('invoices', 'price')) {
                $table->dropColumn('price');
            }
        });
    }

 
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'quantity')) {
                $table->integer('quantity');
            }
            if (!Schema::hasColumn('invoices', 'price')) {
                $table->decimal('price', 10, 2);
            }
        });
    }
};