<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Models\Genre;
use Exception;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    use ApiResponse;

    public function getGenres()
    {
        try {
            $datas = Genre::get();

            return $this->successResponse($datas, 'Berhasil mengambil Daftar Anime', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }
}
