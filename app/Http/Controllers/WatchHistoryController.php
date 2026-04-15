<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Models\WatchHistory;
use Exception;
use Illuminate\Http\Request;

class WatchHistoryController extends Controller
{
    use ApiResponse;

    public function getWatchHistory() {
        try {
            $datas = WatchHistory::get();

            return $this->successResponse($datas, 'Berhasil mengambil daftar Riwayat Menonton', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }
}
