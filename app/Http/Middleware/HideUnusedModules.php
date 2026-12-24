<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Returns 404 for pages of modules that are switched off in config/pharmacy.php. */
class HideUnusedModules
{
    private const C = 'App\\Http\\Controllers\\';

    public function handle(Request $request, Closure $next)
    {
        $action = (string) optional($request->route())->getActionName();
        $module = self::moduleFor($action);
        abort_if($module && !config("pharmacy.modules.$module"), 404);

        return $next($request);
    }

    public static function moduleFor(string $action): ?string
    {
        if (strpos($action, self::C) !== 0) {
            return null;
        }
        $a = substr($action, strlen(self::C));
        $rules = [
            'manufacturing' => '#^Production\\\\|^Product\\\\StockController@(rawMaterial|consume|finishProductReceive|receiveInvoice|stockReportMaterialWise|stockReportFinishGood|warehouseWiseFinishProduct)#i',
            'variations'    => '#^Product\\\\(ProductType|ProductFragrance|Color|Size)Controller@(index|show|edit|destroy)#',
            'service'       => '#^Product\\\\ProductService#',
            // company settings live in the Employee folder but are still needed
            'hr'            => '#^(Hradmin\\\\|Employee\\\\(?!CompanySetting)|Payroll\\\\(?!IncomeController@incomeExpense))#',
        ];
        foreach ($rules as $module => $pattern) {
            if (preg_match($pattern, $a)) {
                return $module;
            }
        }

        return null;
    }
}
