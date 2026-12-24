<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voucher_templates', function (Blueprint $t) {
            $t->string('style')->default('classic');
            $t->string('logo_position')->default('top-left');
            $t->boolean('watermark')->default(true);
            $t->longText('logo')->nullable(); // kept in the database so redeploys don't delete it
        });
    }

    public function down(): void
    {
        Schema::table('voucher_templates', fn (Blueprint $t) => $t->dropColumn(['style', 'logo_position', 'watermark', 'logo']));
    }
};
