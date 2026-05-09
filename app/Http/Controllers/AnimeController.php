<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Models\Anime;
use Exception;
use Illuminate\Http\Request;

class AnimeController extends Controller
{
    use ApiResponse;
    public function getAnimes() {
        try {
            $datas = Anime::with([
                'episodes',
                'genres',
                'schedules',
                'ratings',
                'viewers'
            ])->get();

            return $this->successResponse($datas, 'Berhasil mengambil Daftar Anime', 200);
        } catch (Exception $e) {
            $code = (int) $e->getCode();
            $statusCode = ($code >= 100 && $code <= 599) ? $code : 500; 
            return $this->errorResponse($e->getMessage(), $statusCode);
        }
    }
}
