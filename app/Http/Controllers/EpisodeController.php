<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Models\Episode;
use Exception;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
    use ApiResponse;
    public function getEpisodes() {
        try {
            $datas = Episode::get();

            return $this->successResponse($datas, 'Berhasil mengambil Daftar Episodes', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }
}
