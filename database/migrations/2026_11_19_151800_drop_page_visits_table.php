<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('page_visits');

        if (! Schema::hasTable('settings')) {
            return;
        }

        $description = 'Zillur Rahman is a PHP and Laravel engineer in Dhaka. He builds shop, accounting, payment, and IPTV systems, and is open to new projects.';

        DB::table('settings')
            ->where('key', 'meta_description')
            ->where('value', 'Zillur Rahman builds Laravel apps for shops, accounts, payments, and IPTV. Based in Dhaka, and open to new projects.')
            ->update(['value' => $description]);

        Cache::forget('site.settings');
    }

    public function down(): void
    {
        // Visit history now lives in storage/app/analytics/visits.json.
    }
};
