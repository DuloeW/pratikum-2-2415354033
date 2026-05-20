<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    private array $allUsers = [
        ['id' => 1, 'name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => '2026-05-10'],
        ['id' => 2, 'name' => 'Bob', 'email' => 'bob@example.com', 'created_at' => '2026-04-15'],
        ['id' => 3, 'name' => 'Carol', 'email' => 'carol@example.com', 'created_at' => '2026-05-20'],
        ['id' => 4, 'name' => 'Dave', 'email' => 'dave@example.com', 'created_at' => '2025-10-05'],
    ];

    public function show($year, $month)
    {
        if (!preg_match('/^\d{4}$/', (string) $year) || !is_numeric($month)) {
            return response()->json(['error' => 'Invalid year or month'], 400);
        }

        $month = (int) $month;
        if ($month < 1 || $month > 12) {
            return response()->json(['error' => 'Month must be between 1 and 12'], 400);
        }

        $users = array_values(array_filter($this->allUsers, function ($u) use ($year, $month) {
            $ts = strtotime($u['created_at']);
            if ($ts === false) return false;
            return (int) date('Y', $ts) === (int) $year && (int) date('n', $ts) === (int) $month;
        }));

        return response()->json([
            'year' => (int) $year,
            'month' => $month,
            'user_count' => count($users),
            'users' => $users,
        ]);
    }
}
