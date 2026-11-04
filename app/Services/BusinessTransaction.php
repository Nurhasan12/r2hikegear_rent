<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

final class BusinessTransaction
{
    /**
     * @template T
     *
     * @param  callable(): T  $operation
     * @return T
     *
     * Serialize stock, money and loyalty changes using one database row.
     * The first write also obtains SQLite's write lock before any snapshot read.
     */
    public static function run(callable $operation): mixed
    {
        return DB::transaction(function () use ($operation) {
            DB::table('business_locks')->where('id', 1)->increment('version');

            return $operation();
        }, 5);
    }
}
