<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminFormResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->is('admin/*') || $request->isMethodSafe() || ! $request->expectsJson() || ! $response instanceof RedirectResponse) {
            return $response;
        }

        $session = $request->session();
        $errors = $session->get('errors');
        if ($errors && $errors->any()) {
            $session->forget('errors');

            return response()->json(['message' => $errors->first(), 'errors' => $errors->getBag('default')->messages()], 422);
        }

        $error = $session->get('error');
        $message = $error ?: $session->get('success', 'Opération effectuée.');
        $session->forget(['success', 'error']);

        return response()->json([
            'message' => $message,
            'redirect' => $response->getTargetUrl(),
        ], $error ? 422 : 200);
    }
}
