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
            $datas = Anime::get();

            return $this->successResponse($datas, 'Berhasil mengambil Daftar Anime', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode());
        }
    }
}
