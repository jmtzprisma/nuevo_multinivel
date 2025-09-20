<?php

class Career_plan
{
    protected $awards = [
        [1, 'Consultor', 20000, 'Iphone'],
        [2, 'Agente', 27000, 'Ipad'],
        [3, 'Junior Trader', 37000, 'Reloj'],
        [4, 'Senior Trader', 60000, 'MacBook'],
        [5, 'Master Trader', 220000, 'Crucero Internacional'],
        [6, 'G.M (Operational Manager)', 370000, 'Motocicleta o coche'],
        [7, 'Junior Analyst', 750000, 'BMW'],
        [8, 'Senior Analyst', 980000, 'Audi'],
        [9, 'Master Analyst', 3000000, 'Mercedes'],
        [10, 'Account Manager', 7500000, 'GTR Nissan'],
        [11, 'Director General', 10000000, 'Mercedes + Ranger Rover Vougue'],
    ];

    public function __construct()
    {
    }

    public function all()
    {
        return $this->awards;
    }

    public function find($id)
    {
        foreach ($this->awards as $award)
        {
            if (in_array($id, $award))
                return $award;
        }

        return null;
    }

    public function exitsId($id)
    {
        foreach ($this->awards as $award)
        {
            if (in_array($id, $award))
                return true;
        }

        return false;
    }
}