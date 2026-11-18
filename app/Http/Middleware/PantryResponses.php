<?php
namespace App\Http\Middleware;

use App\Models\Item;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PantryResponses
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if ($request->isMethodSafe()) {
            $response->setVary('X-Requested-With', false);
            if ($request->ajax() && ! ($response instanceof \Symfony\Component\HttpFoundation\StreamedResponse)) {
                $response->headers->set('X-Low-Stock', (string) Item::lowStock()->count());
                $view = $response->getOriginalContent();
                if ($view instanceof View) {
                    foreach ($view->getData() as $value) {
                        if ($value instanceof LengthAwarePaginator) {
                            $response->headers->set('X-Last-Page', (string) $value->lastPage());
                            break;
                        }
                    }
                }
            }
        }
        return $response;
    }
}
