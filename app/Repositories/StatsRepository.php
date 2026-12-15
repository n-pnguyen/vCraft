<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class StatsRepository
{
    public function incrementView(int $id): void
    {
        // GT 7.3.4: tăng nguyên tử bằng câu lệnh có tham số.
        $pdo = DB::connection()->getPdo();
        $pdo->prepare('UPDATE products SET view_count = view_count + 1 WHERE id = ?')->execute([$id]);
    }
}
