<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('topup_requests', function (Blueprint $blueprint) {
            $blueprint->decimal('bonus_amount', 15, 2)->default(0)->after('amount');
        });
    }

    public function down()
    {
        Schema::table('topup_requests', function (Blueprint $blueprint) {
            $blueprint->dropColumn('bonus_amount');
        });
    }
};
