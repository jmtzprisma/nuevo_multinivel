<?php
declare(strict_types=1);

namespace App\Services;

use App\Libraries\Officetoe;
use Plan;
use User;

class RefreshPlan
{
    /**
     * @var float
     */
    private $planValue;
    /**
     * @var float
     */
    private $maxValue;
    /**
     * @var float
     */
    private $accumulation;
    /**
     * @var float|int
     */
    private $percent;
    /**
     * @var float|int
     */
    private $percentRaw;
    /**
     * @var bool
     */
    private $need_refresh;

    public function __construct()
    {
    }

    /**
     * @param User $user
     * @return static
     */
    public static function fromUser(User $user): self
    {
        $plan = Plan::find_by_id($user->address_district);
        $planValue = null === $plan
            ? 1
            : (float)$plan->value;

        $refresh = new self();

        $refresh->planValue = (float)($planValue);
        $refresh->maxValue = (float)($planValue * (Officetoe::getAccountLimitToRefreshPlan() / 100));
        $refresh->accumulation = (float)$user->acm_daily;
        $refresh->percent = ($refresh->accumulation / $refresh->maxValue) * 100;
        $refresh->percentRaw = ($refresh->accumulation * Officetoe::getAccountLimitToRefreshPlan()) / $refresh->maxValue;
        $refresh->need_refresh = $refresh->percent >= 100.00;

        return $refresh;
    }

    /**
     * @return float
     */
    public function getPlanValue(): float
    {
        return $this->planValue;
    }

    /**
     * @return mixed
     */
    public function getMaxValue()
    {
        return $this->maxValue;
    }

    /**
     * @return float
     */
    public function getAccumulation(): float
    {
        return $this->accumulation;
    }

    /**
     * @return float|int
     */
    public function getPercent()
    {
        return $this->percent;
    }

    /**
     * @return float|int
     */
    public function getPercentRaw()
    {
        return number_format($this->percentRaw, 2, '.', '');
    }

    /**
     * @return bool
     */
    public function isNeedRefresh(): bool
    {
        return $this->need_refresh;
    }

    /**
     * @return int
     */
    public function getMaxPercentToRefreshPlan(): int
    {
        return Officetoe::getAccountLimitToRefreshPlan();
    }
}