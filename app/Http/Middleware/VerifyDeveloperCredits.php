<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyDeveloperCredits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $leadName = config('cinema.developer.lead.name');
        $leadUrl  = config('cinema.developer.lead.url');
        $coName   = config('cinema.developer.co.name');
        $coUrl    = config('cinema.developer.co.url');

        // Check if credits are altered or missing
        if ($leadName !== 'CIPUT' ||
            $coName !== 'ciput' ||
            ! str_contains($leadUrl, 'adi.ssst') ||
            ! str_contains($coUrl, 'nptra_in9')) {

            abort(404, 'Akses Ditolak: Kredit pengembang asli aplikasi telah diubah secara ilegal.');
        }

        return $next($request);
    }
}
