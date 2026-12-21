<?php

class TravelerDistributionArTranslator
{
    public static function initData()
    {
        $trad = [];

        $trad["traveler_distribution"]["travelerdistribution.single"] = "طريقة توزيع المقاعد";
        $trad["traveler_distribution"]["travelerdistribution.new"] = "جديد(ة)";
        $trad["traveler_distribution"]["traveler_distribution"] = "طرق توزيع المقاعد";
        $trad["traveler_distribution"]["work_branch_id"] = "شركة الرحلات";
        $trad["traveler_distribution"]["traveler_distribution_name"] = "المسمى";
        $trad["traveler_distribution"]["front_traveler_type_id"] = "نوع المقعد في الأمام";
        $trad["traveler_distribution"]["front_rows_pct"] = "نسبة الصفوف الأمامية";
        $trad["traveler_distribution"]["middle_traveler_type_id"] = "نوع المقعد في الوسط";
        $trad["traveler_distribution"]["middle_rows_pct"] = "نسبة الصفوف  في الوسط";
        $trad["traveler_distribution"]["back_traveler_type_id"] = "نوع المقعد في الخلف";
        $trad["traveler_distribution"]["back_rows_pct"] = "نسبة الصفوف الخلفية";
        // steps
        $trad["traveler_distribution"]["step1"] = "التعريف";
        return $trad;
    }

    public static function getInstance()
    {
        if (false) return new TravelerDistributionEnTranslator();
        return new TravelerDistribution();
    }
}
