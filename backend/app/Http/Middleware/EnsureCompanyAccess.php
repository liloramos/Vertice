<?php

namespace App\Http\Middleware;

use App\Models\AiResponseSuggestion;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\PrintJob;
use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, Response::HTTP_UNAUTHORIZED);

        if ($user->company_id === null) {
            abort_unless($user->hasRole(Role::SUPER_ADMIN), Response::HTTP_FORBIDDEN);

            return $next($request);
        }

        foreach ($request->route()->parameters() as $resource) {
            if ($resource instanceof Conversation || $resource instanceof AiResponseSuggestion
                || $resource instanceof Order || $resource instanceof PrintJob) {
                abort_unless((int) $resource->company_id === (int) $user->company_id, Response::HTTP_NOT_FOUND);
            }
        }

        return $next($request);
    }
}
