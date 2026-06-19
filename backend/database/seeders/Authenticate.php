<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            return route('login');
        }

        return null;
    }
}


/*
Explanation:

namespace App\Http\Middleware;: This line declares the namespace for the middleware.

use Illuminate\Auth\Middleware\Authenticate as Middleware;: This line imports the base Authenticate middleware class and aliases it as Middleware.

use Illuminate\Http\Request;: This line imports the Request class.

class Authenticate extends Middleware: This line defines the Authenticate class, which extends the base Middleware class.

protected function redirectTo(Request $request): ?string: This method is overridden to customize the redirect behavior.

if (! $request->expectsJson()): This condition checks if the request does not expect a JSON response, which typically indicates a non-API request.

return route('login');: If the request is not an API request, the user is redirected to the login route.

return null;: If the request is an API request (expects JSON), null is returned, preventing the redirect and allowing the unauthenticated exception to be handled by the API exception handler, which should return a 401 Unauthorized response.*/