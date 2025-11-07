<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangIds = DB::table('barang')->pluck('id')->toArray();
        if (empty($barangIds)) {
            return;
        }

        $today = Carbon::now();
        $start = Carbon::create(2025, 11, 1)->startOfDay();
        $endDay = ($today->year === 2025 && $today->month === 11) ? max(1, $today->day - 1) : 30;
        $end = Carbon::create(2025, 11, $endDay)->endOfDay();

        $totalTransactions = 50;
        $assignedCounts = array_fill_keys($barangIds, 0);
        for ($i = 0; $i < $totalTransactions; $i++) {
            $assignedCounts[$barangIds[array_rand($barangIds)]]++;
        }

        $rows = [];

        $splitPositive = function (int $total, int $parts) {
            if ($parts <= 0) {
                return [];
            }
            if ($parts === 1) {
                return [$total];
            }
            $cuts = [];
            for ($i = 0; $i < $parts - 1; $i++) {
                $cuts[] = random_int(1, $total);
            }
            $cuts[] = 0;
            $cuts[] = $total;
            sort($cuts);
            $pieces = [];
            for ($i = 1; $i < count($cuts); $i++) {
                $pieces[] = $cuts[$i] - $cuts[$i - 1];
            }
            return $pieces;
        };

        foreach ($assignedCounts as $barangId => $count) {
            if ($count <= 0) continue;

            $masukCount = random_int(1, $count);
            $keluarCount = $count - $masukCount;

            $totalMasuk = random_int($masukCount, max($masukCount, $masukCount * 50));
            if ($keluarCount > 0) {
                $maxKeluar = $totalMasuk;
                $cap = max(1, $keluarCount * 40);
                $totalKeluar = random_int(0, min($maxKeluar, $cap));
            } else {
                $totalKeluar = 0;
            }

            $finalStock = $totalMasuk - $totalKeluar;

            $masukAmounts = $splitPositive($totalMasuk, $masukCount);
            $keluarAmounts = $keluarCount > 0 ? $splitPositive($totalKeluar, $keluarCount) : [];

            $txs = [];
            foreach ($masukAmounts as $amt) {
                $txs[] = ['tipe' => 'masuk', 'jumlah' => $amt];
            }
            foreach ($keluarAmounts as $amt) {
                $txs[] = ['tipe' => 'keluar', 'jumlah' => max(1, $amt)];
            }

            shuffle($txs);

            foreach ($txs as $tx) {
                $timestamp = Carbon::create(
                    2025,
                    11,
                    random_int($start->day, $end->day),
                    random_int(0, 23),
                    random_int(0, 59),
                    random_int(0, 59)
                );

                $rows[] = [
                    'barang_id' => $barangId,
                    'user_id' => 1,
                    'tipe' => $tx['tipe'],
                    'jumlah' => $tx['jumlah'],
                    'created_at' => $timestamp->toDateTimeString(),
                    'updated_at' => $timestamp->toDateTimeString(),
                ];
            }

            DB::table('barang')->where('id', $barangId)->update(['stok' => $finalStock]);
        }

        if (count($rows) > $totalTransactions) {
            $rows = array_slice($rows, 0, $totalTransactions);
        } elseif (count($rows) < $totalTransactions) {
            $needed = $totalTransactions - count($rows);
            $sample = $rows ?: [];
            for ($i = 0; $i < $needed; $i++) {
                if (empty($sample)) break;
                $r = $sample[array_rand($sample)];
                $r['created_at'] = Carbon::create(2025, 11, random_int($start->day, $end->day), random_int(0,23), random_int(0,59), random_int(0,59))->toDateTimeString();
                $r['updated_at'] = $r['created_at'];
                $rows[] = $r;
            }
        }

        if (!empty($rows)) {
            DB::table('transaksi')->insert($rows);
        }
    }
}
