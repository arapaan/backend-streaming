<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Models\Friendship;
use Exception;
use Illuminate\Http\Request;

class FriendshipController extends Controller
{
    use ApiResponse;
    public function getFriendship() {
        try {
            $datas = Friendship::get();

            return $this->successResponse($datas, 'Berhasil mengambil Daftar Teman', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }
}
