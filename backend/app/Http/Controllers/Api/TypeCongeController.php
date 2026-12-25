<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TypeConge;
use Illuminate\Http\JsonResponse;

class TypeCongeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(TypeConge::all(['id_type', 'libelle_type', 'description']));
    }
}
