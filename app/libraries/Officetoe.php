<?php
declare(strict_types=1);

namespace App\Libraries;

class Officetoe
{
    // Ex:      3.5 => 350%
    public const INVESTED_CAPITAL = 3.50;

    // Example: 350%
    public const ACCOUNT_LIMIT_TO_REFRESH_PLAN = 220;

    /**
     *
     * Indicador necesario para forzar al usuario a actualizar
     * su plan actual a uno de mayor capacidad.
     * Valor indicado en int:
     *
     * Ejm: para 220% del plan actual, el valor deberá ser "220".
     *
     * @return int
     */
    public static function getAccountLimitToRefreshPlan(): int
    {
        $settings = \Setting::first();

        return (int)$settings->account_refresh_plan;
//        return self::ACCOUNT_LIMIT_TO_REFRESH_PLAN;
    }
}