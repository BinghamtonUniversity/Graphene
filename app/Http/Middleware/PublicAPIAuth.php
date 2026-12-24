<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Closure;
use App\User;
use App\Site;
use App\App;
use App\AppDeveloper;
use App\GroupMember;
use App\GroupAdmin;
use App\Group;
use App\GroupComposite;
use App\Tag;
use App\APIUser;

class PublicAPIAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $logged_in = false;
        $app_name = null;
        
        //12/24/2026, AKT --  IP Checks
        $ipisok=false;
        foreach(config('app.allowed_ips', []) as $ip) {
            if (str_starts_with(request()->ip(), $ip)) {
                $ipisok = true;
                break;
            }
        }
        if(!$ipisok){
            return response()->make('Access denied.', 403);
        }
        //12/24/2026, AKT --  IP Checks DONE

        if ($request->header('PHP_AUTH_USER', null) && $request->header('PHP_AUTH_PW', null)) {
            $username = $request->header('PHP_AUTH_USER');
            $password = $request->header('PHP_AUTH_PW');
            $user = APIUser::where('site_id', config('app.site')->id)->
                where('app_name', '=', $username)->first();
            if (!is_null($user) && $username === $user->app_name && $user->check_app_secret($password)) {
                $logged_in = true;
                $app_name = $user->app_name;
            }
        }
        
        if ($logged_in === false) {
            $this->logRequest($request, false, false, 401, $username ?? null);
            $headers = ['WWW-Authenticate' => 'Basic'];
            return response()->make('Invalid credentials.', 401, $headers);
        }

        // If unique_id was passed as part of the API, attempt to authenticate as that user.
        if (!is_null($request->route('unique_id'))) {
            $current_user = User::where('unique_id', $request->route('unique_id'))->first();
            if (is_null($current_user)) {
                $this->logRequest($request, true, false, 404, $username ?? null);
                return response()->make('User '.$request->route('unique_id').' not found!', 404);
            }
            Auth::login($current_user);
        }

        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            $this->logRequest($request, true, false, 500, $username ?? null);
            throw $e;
        }

        $status = method_exists($response, 'getStatusCode') ? $response->getStatusCode() : 200;
        $successful = $status >= 200 && $status < 400;
        $this->logRequest($request, true, $successful, $status, $username ?? null);

        return $response;
    }

    protected function logRequest($request, bool $validCredentials, bool $successful, int $status, ?string $appName): void
    {
        Log::channel('api')->info('API request', [
            'timestamp' => now()->toIso8601String(),
            'ip' => $request->ip(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'valid_credentials' => $validCredentials,
            'successful' => $successful,
            'status' => $status,
            'app_name' => $appName,
        ]);
    }
}