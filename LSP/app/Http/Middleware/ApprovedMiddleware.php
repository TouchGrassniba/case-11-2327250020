<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApprovedMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        $user = $request->user();

        if (!$user || !$user->isApproved()) {

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda belum disetujui.',
                    'status' => $user?->status,
                ], 403);
            }

            return redirect()->route('account.status')->with(
                'error',
                'Akun Anda belum disetujui oleh admin.'
            );
        }

        return $next($request);
    }
}