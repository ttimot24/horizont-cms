<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class PluginMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

        if ($request->is(config('horizontcms.backend_prefix').'/plugin/run/*')) {

            $plugin = app()->plugins->get(Str::studly($request->segment(4)));

            if (isset($plugin)) {

                View::addNamespace('plugin', [
                    $plugin->getPath().DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'View',
                    $plugin->getPath().DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views',
                ]);
            }

        }

        return $next($request);
    }
}
