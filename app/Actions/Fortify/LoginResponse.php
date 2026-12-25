<?php

namespace App\Actions\Fortify;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    
    public function toResponse($request)
    {
        $home = config('fortify.home');
        
        return $request->wantsJson()
            ? new JsonResponse('', 204)
            : \Inertia\Inertia::location($home);
    }
}
