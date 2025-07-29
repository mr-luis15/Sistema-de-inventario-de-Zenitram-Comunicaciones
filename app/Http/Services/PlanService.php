<?php

namespace App\Http\Services;
use App\Models\Plan;

class PlanService
{
    public static function generateFolio()
    {
        do {
            $folio = rand(100000, 999999);
        } while (Plan::where('folio', $folio)->exists());

        return $folio;
    }
}
