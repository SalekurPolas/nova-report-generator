<?php

namespace Salekur\NovaReportGenerator\Http\Middleware;

use Laravel\Nova\Nova;
use Salekur\NovaReportGenerator\NovaReportGenerator;

class Authorize {
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request):mixed  $next
     * @return \Illuminate\Http\Response
     */
    public function handle($request, $next) {
        $tool = collect(Nova::registeredTools())->first([$this, 'matchesTool']);

        if (is_null($tool)) {
            abort(403, 'Nova Report Generator is not registered. Add it to the tools() method of your NovaServiceProvider.');
        }

        return $tool->authorize($request) ? $next($request) : abort(403);
    }

    /**
     * Determine whether this tool belongs to the package.
     *
     * @param  \Laravel\Nova\Tool  $tool
     * @return bool
     */
    public function matchesTool($tool) {
        return $tool instanceof NovaReportGenerator;
    }
}
