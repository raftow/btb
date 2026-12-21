<?php

class TravelerDistributionEnTranslator
{
    public static function initData()
    {
        $trad = [];

        $trad["traveler_distribution"]["travelerdistribution.single"] = "Bus model";
        $trad["traveler_distribution"]["travelerdistribution.new"] = "new";
        $trad["traveler_distribution"]["traveler_distribution"] = "Bus models";
        $trad["traveler_distribution"]["work_branch_id"] = "Branch";
        $trad["traveler_distribution"]["traveler_distribution_name"] = "Bus model name";
        $trad["traveler_distribution"]["front_traveler_type_id"] = "Seat type";
        $trad["traveler_distribution"]["front_rows_pct"] = "Front rows pct";
        $trad["traveler_distribution"]["middle_traveler_type_id"] = "The middle traveler type";
        $trad["traveler_distribution"]["middle_rows_pct"] = "Middle rows pct";
        $trad["traveler_distribution"]["back_traveler_type_id"] = "Seat type";
        $trad["traveler_distribution"]["back_rows_pct"] = "Back rows pct";
        // steps
        $trad["traveler_distribution"]["step1"] = "Definition";
        return $trad;
    }

    public static function getInstance()
    {
        if (false) return new TravelerDistributionArTranslator();
        return new TravelerDistribution();
    }
}
