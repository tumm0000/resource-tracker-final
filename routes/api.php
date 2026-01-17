<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/test', function () {

    try {
        // Simpele check: Is er verbinding?
        DB::connection()->getPdo();

        return response()->json([
            'status'  => '✅ GESLAAGD',
            'bericht' => 'Database verbinding is geslaagd',
            'db_host' => config('database.connections.mysql.host')

        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => '❌ MISLUKT',
            'fout'    => $e->getMessage(), //check of poort 3306 is
        ], 500);
    }
});