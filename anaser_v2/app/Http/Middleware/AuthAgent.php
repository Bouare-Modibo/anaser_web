<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Agent;
use Carbon\Carbon;

class AuthAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next){
        
        $token = $request->header('Authorization');

        // Cas 1 : Aucun token fourni
        if (!$token) {
            return response()->json([
                'status' => 401,
                'message' => 'Aucun token fourni. Veuillez vous connecter.'
            ], 401);
        }

        $agent = Agent::where('api_token', $token)->first();

        // Cas 2 : Token inconnu (faux token, modifié à la main)
        if (!$agent) {
            return response()->json([
                'status' => 401,
                'code' => 'TOKEN_INVALID',
                'message' => 'Token invalide. Reconnexion requise.'
            ], 401);
        }

        // Cas 3 : Token expiré
        if (!$agent->api_token_expires_at || Carbon::now()->greaterThan($agent->api_token_expires_at)) {
            return response()->json([
                'status' => 401,
                'code' => 'TOKEN_EXPIRED',
                'message' => 'Session expirée. Veuillez vous reconnecter.'
            ], 401);
        }

        // Optionnel : attacher l'agent au request si tu veux l'utiliser après
        $request->merge(['agent' => $agent]);

        // Token valide → continuer
        return $next($request);
    }

}
