<?php

namespace App\Service;

use App\Entity\Snack;
use App\Repository\AvisRepository;

class StatsService
{
    public function __construct(private AvisRepository $avisRepo) {}

    public function getSnackAverage(Snack $snack): float
    {
        $menus = $snack->getMenus();
        if (count($menus) === 0) return 0.0;

        $totalAverages = 0;
        foreach ($menus as $menu) {
            $totalAverages += $this->avisRepo->getAverageForMenu($menu->getId());
        }

        return round($totalAverages / count($menus), 2);
    }
}
