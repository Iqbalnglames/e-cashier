<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class TransactionNumber
{
    public static function generate(): string
    {
        return DB::transaction(function () {
            $now = now();
            $date = $now->toDateString();

            // insert 1, atau tambah 1 jika tanggalnya sudah ada
            DB::table('transaction_counters')->upsert(
                [['date' => $date, 'last_number' => 1]],
                ['date'],
                ['last_number' => DB::raw('transaction_counters.last_number + 1')]
            );

            $number = DB::table('transaction_counters')
                ->where('date', $date)
                ->value('last_number');

            return sprintf('INV-%s-%04d', $now->format('Ymd'), $number);
        }, 3);
    }
}