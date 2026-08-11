<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PartialSignup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PartialSignupController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
        $this->middleware('throttle:10,1');
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'signup_source' => ['nullable', 'string', 'max:255'],
            'company_website' => ['nullable', 'max:0'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'invalid'], 422);
        }

        $data = $validator->validated();

        PartialSignup::query()->updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'signup_source' => $data['signup_source'] ?? null,
                'ip_address' => $request->ip(),
            ]
        );

        return response()->json(['status' => 'ok']);
    }
}
