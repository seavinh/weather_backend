<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Foundation\Auth;
use App\Models\blog;
class blogController extends Controller
{
    //
    public function store(Request $request): JsonResponse
    { 
        $validator = Validator::make(data: $request->all(), rules:[
            'title' => 'required|string',
            'detail' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'data' => $validator->errors()
            ], 202);
        }

        $blog = blog::create(attributes: [
          
            "title"=> $request->title,
            "detail"=>$request ->detail
        ]);
        return response()->json($blog, 201);
    }
}
