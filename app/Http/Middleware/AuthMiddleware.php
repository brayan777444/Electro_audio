namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('usuario')) {
            return redirect('/login')->with('error', 'Debes iniciar sesión primero');
        }
        return $next($request);
    }
}
