<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WriterLoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $writer=Writer::where('email',$request->email)->first();
        if ($writer && Hash::check($request->password, $writer->password)) {
            $token=$writer->createToken('writer-token')->accessToken;
            return response()->json([
                'token' => $token,
                'writer' => $writer,
            ]);
        }
        return response()->json([
            'message' => 'invalid credentials',
        ],401);

    }
}
