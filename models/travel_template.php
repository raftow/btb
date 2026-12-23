<?php

$file_dir_name = dirname(__FILE__);

// old include of afw.php

class TravelTemplate extends BtbObject
{
    /**
     * @var array
     */
    private $generated_bus_program;

    public static $MY_ATABLE_ID = 13742;
    // إجراء إحصائيات حول برامج الرحلات 
    public static $BF_STATS_TRAVEL_TEMPLATE = 104046;
    // إدارة برامج الرحلات 
    public static $BF_QEDIT_TRAVEL_TEMPLATE = 104041;
    // إنشاء برنامج رحلة 
    public static $BF_EDIT_TRAVEL_TEMPLATE = 104040;
    // الاستعلام عن برنامج رحلة 
    public static $BF_QSEARCH_TRAVEL_TEMPLATE = 104045;
    // البحث في برامج الرحلات 
    public static $BF_SEARCH_TRAVEL_TEMPLATE = 104044;
    // عرض تفاصيل برنامج رحلة 
    public static $BF_DISPLAY_TRAVEL_TEMPLATE = 104043;
    // مسح برنامج رحلة 
    public static $BF_DELETE_TRAVEL_TEMPLATE = 104042;


    public static $TRAVEL_STATUS_ARRIVED = 60;

    // BOOKING - مفتوحة للحجز  
    public static $TRAVEL_STATUS_BOOKING = 30;

    // GOING - الإستعداد للمغادرة  
    public static $TRAVEL_STATUS_GOING = 40;

    // GONE - غادرت  
    public static $TRAVEL_STATUS_GONE = 50;

    // ORGANIZE - في طور التنظيم  
    public static $TRAVEL_STATUS_ORGANIZE = 20;

    // PREPARE - في طور الإعداد  
    public static $TRAVEL_STATUS_PREPARE = 10;

    // RETURNED - انتهت الرحلة  
    public static $TRAVEL_STATUS_RETURNED = 80;

    // RETURNING - راجعة  
    public static $TRAVEL_STATUS_RETURNING = 70;

    public static $DATABASE        = "";
    public static $MODULE            = "btb";
    public static $TABLE            = "";
    public static $DB_STRUCTURE = null;

    public $travelListCount = -99;
    public function __construct()
    {
        parent::__construct("travel_template", "id", "btb");
        BtbTravelTemplateAfwStructure::initInstance($this);
    }

    public static function loadById($id)
    {
        $obj = new TravelTemplate();
        $obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }

    public function select_visibilite_horizontale($dropdown = false)
    {
        // VH for branch
        $branchIsCond = WorkBranch::getCurrentBranchIdsCond("me.work_branch_id");
        $this->where($branchIsCond);
        $selects = [];
        $this->select_visibilite_horizontale_default($dropdown, $selects);
    }


    public function travelsExists(string $field_name, string $col_struct)
    {
        return ($this->getTravelListCount() > 0);
    }



    protected function initObject()
    {
        $objme = AfwSession::getUserConnected();

        if ($objme) {
            $org_unit_id = $objme->getMyDepartmentId();
            if (!$org_unit_id) $org_unit_id = $objme->getMyOrganizationId();
            $work_branch_id = WorkBranch::fromOrgunitIdToWorkbranchId($org_unit_id);
            $this->set("work_branch_id", $work_branch_id);
            $this->silentField("work_branch_id");
            $compObj = $this->het("work_branch_id");
            if ($compObj) {
                $depart_city_id = $compObj->getVal("city_id");
                $this->set("depart_city_id", $depart_city_id);
                $this->silentField("depart_city_id");
            }
        }

        return true;
    }

    public static function loadAllTTOfCompany($work_branch_id)
    {
        $obj = new TravelTemplate();
        if (!$work_branch_id) throw new AfwRuntimeException("loadAllTTOfCompany : work_branch_id is mandatory field");
        $obj->select("work_branch_id", $work_branch_id);

        return $obj->loadMany();
    }

    public static function loadByMainIndex($work_branch_id, $travel_template_name, $create_obj_if_not_found = false)
    {
        $obj = new TravelTemplate();
        if (!$work_branch_id) throw new AfwRuntimeException("loadByMainIndex : work_branch_id is mandatory field");
        if (!$travel_template_name) throw new AfwRuntimeException("loadByMainIndex : travel_template_name is mandatory field");


        $obj->select("work_branch_id", $work_branch_id);
        $obj->select("travel_template_name", $travel_template_name);

        if ($obj->load()) {
            if ($create_obj_if_not_found) $obj->activate();
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("work_branch_id", $work_branch_id);
            $obj->set("travel_template_name", $travel_template_name);

            $obj->insert();
            $obj->is_new = true;
            return $obj;
        } else return null;
    }

    // day of week in case of travel weekly
    public function calcDow()
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $tfrequency_enum = $this->getVal("tfrequency_enum");
        if ($tfrequency_enum == 2) {
            $first_travel_date = $this->getVal("first_travel_date");
            return AfwDateHelper::dayNameForDate(AfwDateHelper::hijriToGreg($first_travel_date), $lang);
        }

        return "---";
    }


    public function getDisplay($lang = "ar")
    {
        $data = array();
        $link = array();


        //list($data[0],$link[0]) = $this->displayAttribute("work_branch_id",false, $lang);
        $data[0] = "P" . $this->id;
        $data[1] = $this->getVal("name_$lang");
        $tfrequency_enum = $this->getVal("tfrequency_enum");
        if ($tfrequency_enum == 1) {
            $data[2] = $this->tf("daily") . " " . $this->getVal("travel_time");
        } elseif ($tfrequency_enum == 2) {


            $data[2] = $this->dow; //." ".$first_travel_date;
            $data[3] = $this->getVal("travel_time");
        } else {
            $data[2] = $this->decode("tfrequency_enum");
        }

        $data[4] = $this->getVal("travel_period") . " يوم";
        $data[5] = $this->decode("travel_level");
        /*
                list($data[2],$link[2]) = $this->displayAttribute("first_travel_date",false, $lang);
                $data[2] = "أول رحلة يوم ". $data[2];*/

        return "برنامج : " . implode("-", $data);
    }

    public function getShortDisplay($lang = "ar")
    {
        $data = array();
        $link = array();

        $data[0] = "P" . $this->id;
        $data[1] = $this->getVal("name_$lang");
        $tfrequency_enum = $this->getVal("tfrequency_enum");
        if ($tfrequency_enum == 1) {
            $data[2] = $this->tf("daily") . " " . $this->getVal("travel_time");
        } elseif ($tfrequency_enum == 2) {
            $first_travel_date = $this->getVal("first_travel_date");
            $dow = AfwDateHelper::dayNameForDate(AfwDateHelper::hijriToGreg($first_travel_date), $lang);

            $data[2] = $dow . " " . $this->getVal("travel_time");
        }


        return implode("-", $data);
    }







    protected function getOtherLinksArray($mode, $genereLog = false, $step = "all")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $otherLinksArray = $this->getOtherLinksArrayStandard($mode);
        $my_id = $this->getId();
        $displ = $this->getDisplay($lang);

        if ($mode == "mode_travelTemplateTripList") {
            unset($link);
            $my_id = $this->getId();
            $link = array();
            $title = "إدارة الرحلات القصيرة";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_qedit.php&cl=TravelTemplateTrip&currmod=btb&id_origin=$my_id&class_origin=TravelTemplate&module_origin=btb&newo=-1&limit=30&ids=all&fixmtit=$title_detailed&fixmdisable=1&fixm=travel_template_id=$my_id&sel_travel_template_id=$my_id";
            $link["TITLE"] = $title;
            $link["PUBLIC"] = true;
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_busList") {
            unset($link);
            $my_id = $this->getId();
            $link = array();
            $title = "إدارة المركبات";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_qedit.php&cl=TravelTemplateBus&currmod=btb&id_origin=$my_id&class_origin=TravelTemplate&module_origin=btb&newo=-1&limit=30&ids=all&fixmtit=$title_detailed&fixmdisable=1&fixm=travel_template_id=$my_id&sel_travel_template_id=$my_id&return_mode=1&popup=1";
            $link["TITLE"] = $title;
            $link["PUBLIC"] = true;
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_seatPricingList") {
            if (true) // $this->pricesAreUpdatable()
            {
                unset($link);
                $link = array();
                $title = "تعديل أسعار المقاعد";
                $title_detailed = $title . "لـ : " . $displ;

                $link["URL"] = "main.php?Main_Page=afw_mode_crossed.php&cl=TravelTemplateSeatPricing&currmod=btb&ccol=seat_category_enum&cfield=period_title&cvalue=price&ids=all&id_origin=$my_id&class_origin=TravelTemplate&module_origin=btb&method_back=4128b2&step_origin=8&fixmtit=$title_detailed&sel_travel_template_id=$my_id&return_mode=1";
                $link["TITLE"] = $title;
                $link["UGROUPS"] = array();
                $otherLinksArray[] = $link;
            }
        }

        if ($mode == "mode_sakanPricingList") {
            if (true) // $this->pricesAreUpdatable()
            {
                unset($link);
                $link = array();
                $title = "إدارة أسعار السكن ";
                $title_detailed = $title . "لـ : " . $displ;
                $link["URL"] = "main.php?Main_Page=afw_mode_crossed.php&cl=TravelTemplateSakanPricing&currmod=btb&ccol=roombed_enum&cfield=period_title&cvalue=price&ids=all&id_origin=$my_id&class_origin=TravelTemplate&module_origin=btb&step_origin=9&fixmtit=$title_detailed&sel_travel_template_id=$my_id&return_mode=1";
                $link["TITLE"] = $title;
                $link["UGROUPS"] = array();
                $otherLinksArray[] = $link;
            }
        }



        return $otherLinksArray;
    }

    protected function getPublicMethods()
    {

        $pbms = array();

        $color = "green";
        $title_ar = "إنشاء آلي للسفرات القصيرة";
        $pbms["ah12yU"] = array(
            "METHOD" => "genereTrips",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'MODE' => array("mode_travelTemplateTripList" => true),
            'STEP' => 6
        );


        $color = "green";
        $title_ar = "تحديث مركبات البرنامج";
        $pbms["As458Y"] = array(
            "METHOD" => "genereBusList",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => $this->stepOfAttribute("travelTemplateBusList"),
        );

        $color = "red";
        $title_ar = "إعادة حساب أسعار المقاعد";
        $methodName = "updateSeatPricing";
        $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
            "METHOD" => $methodName,
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => 8
        );

        $color = "red";
        $title_ar = "تعميم أسعار المقاعد على الرحلات القادمة";
        $methodName = "publishSeatPricing";
        $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
            "METHOD" => $methodName,
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => 8
        );

        $color = "green";
        $title_ar = "تحديث  جدول أسعار السكن";
        $methodName = "updateSakanPricing";
        $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
            "METHOD" => $methodName,
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'CONFIRMATION_NEEDED' => true,
            'CONFIRMATION_QUESTION' => array(
                'ar' => "هل تريد فعلا تحديث  جدول أسعار السكن؟",
                'en' => "....."
            ),
            'CONFIRMATION_WARNING' => array(
                'ar' => "سوف يتم إعادة حساب السعر بحسب الفترة والبرنامج ويتم مسح أي تسعير يدوي تم إدخاله سابقا",
                'en' => "....."
            ),
            'STEP' => 9
        );

        $color = "green";
        $title_ar = "تحديث الرحلات المقبلة";
        $pbms["xc123B"] = array(
            "METHOD" => "genereNextTravels",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'MODE' => array("mode_travelList" => true),
            'STEP' => 10
        );

        $color = "green";
        $title_ar = "تهيئة الرحلات وفتح الحجز";
        $pbms["hwe87o"] = array(
            "METHOD" => "bootstrapTravelsToNewStatus",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => 10
        );

        //multi-travel-type
        $color = "red";
        $title_ar = "ترتيب المقاعد بدون فصل";
        $pbms["mxt456"] = array(
            "METHOD" => "seatsMixed",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => 3
        );
        $color = "blue";
        $title_ar = "ترتيب المقاعد مع فصل الرجال عن النساء";
        $pbms["mfs456"] = array(
            "METHOD" => "seatsMFSeparation",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => 3
        );
        $color = "green";
        $title_ar = "ترتيب المقاعد مع فصل الرجال عن العوائل";
        $pbms["mxs456"] = array(
            "METHOD" => "seatsMXSeparation",
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'STEP' => 3
        );
        //multi-travel-type


        $color = "orange";
        $title_ar = "تحديث جبري لتوزيع فئات المقاعد والمسافرين";
        $methodName = "forceUpdateSeatsTravelTypes";
        $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
            "METHOD" => $methodName,
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "PUBLIC" => true,
            "BF-ID" => "",
            'CONFIRMATION_NEEDED' => true,
            'CONFIRMATION_QUESTION' => array(
                'ar' => "هل تريد فعلا تحديث جبري لتوزيع فئات المقاعد والمسافرين؟",
                'en' => "....."
            ),
            'CONFIRMATION_WARNING' => array(
                'ar' => "عملية غير قابلة للتراجع",
                'en' => "....."
            ),
            'STEP' => 3
        );






        return $pbms;
    }

    public function seatsMixed($lang = 'ar')
    {
        $this->set("traveler_type_mfk", ",5,");
        $this->commit();

        return ["", "تم ترتيب المقاعد بدون فصل"];
    }

    public function seatsMFSeparation($lang = 'ar')
    {
        $this->set("traveler_type_mfk", ",1,2,5,");
        $this->commit();

        return ["", "تم ترتيب المقاعد مع فصل الرجال عن النساء"];
    }

    public function seatsMXSeparation($lang = 'ar')
    {
        $this->set("traveler_type_mfk", ",1,3,");
        $this->commit();

        return ["", "تم ترتيب المقاعد مع فصل الرجال عن العوائل"];
    }


    public function getFxTitle($lang = 'ar')
    {
        if ($this->myMFKValueContain("traveler_type_mfk", 3)) $return = "عوائل";
        elseif ($this->myMFKValueContain("traveler_type_mfk", 2)) $return = "نساء";
        else $return = "المسافرين";
        // die("rafik dbg 261206 getFxTitle return=$return when traveler_type_mfk=" . $this->getVal("traveler_type_mfk"));
        return $return;
    }




    public function myWeekPeriod()
    {
        // رحلات اسبوعية ينظر في يوم الرحلة
        // @todo 

        // رحلات يومية ممكن ويكاند ممكن وسط اسبوع
        // وكذلك جميع الانواع غير الاسبوعية

        //
        return [1, 2];
    }

    /**
     * @return float
     */
    public function calcSeatBasePrice($what = "value", $week_period_enum = 0, $period_type_enum = 0, $yperiod_id = 0, $returnReport = false)
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        /**
         * @var Bus $busExampleObj 
         */
        $busExampleObj = $this->het("example_bus_id");
        if (!$busExampleObj) return 0.0;
        $report_bus_example = "نموذج الباص : " . $busExampleObj->getDisplay($lang) . " <br> الرقم التسلسلي : " . $busExampleObj->id;
        $travelProgramObj = $this->calcTravel_program_id($what = 'object');
        $report_travel_prog = "قالب الرحلة : " . $travelProgramObj->getDisplay($lang);

        $travel_program_id = $travelProgramObj->id;

        $company_name = $this->decode("work_branch_id", '', false, "ar");

        $days_nb = $this->calcTravel_duration();
        $nbSeats = $busExampleObj->calcNb_seats();

        list($busTotalPrice, $errors_arr, $report_arr,) = $busExampleObj->getBusTotalPrice($travel_program_id, $days_nb, $week_period_enum, $period_type_enum, $yperiod_id, $company_name);
        if ($busTotalPrice < 0) $report = implode(" => ", $report_arr) . "; " . implode(" => ", $errors_arr);
        else $report = "<pre class='php'>$busTotalPrice = busExampleObj->getBusTotalPrice($travel_program_id, $week_period_enum, $period_type_enum, $yperiod_id, $days_nb, $company_name), nbSeats=$nbSeats</pre>";

        if (!$nbSeats) $base_price = 0.0;
        else $base_price = round(100 * $busTotalPrice / $nbSeats) / 100;

        if (!$returnReport) return $base_price;
        else return [$base_price, $report_bus_example . "<br>" . $report_travel_prog . "<br>" . $report];
    }

    /***************************************** */
    public function updateSeatPricing($lang = "ar", $reset_all = true)
    {
        $ttsprCount = 0;
        $ttsprCountUpdate = 0;
        list($wp_min, $wp_max) = $this->myWeekPeriod();
        $workBranchObj = $this->het("work_branch_id");
        $wbYperiodList = $workBranchObj->get("yperiodList");
        $wbYperiodCount = count($wbYperiodList);
        $wbYperiodCountReport = $wbYperiodCount ? "$wbYperiodCount مواسم" : "لا يوجد مواسم";
        $price_report_arr = [];
        $seat_category_men = $workBranchObj->getVal("seat_category_men");
        $seat_category_men = trim($seat_category_men, ",");
        if (!$seat_category_men) $seat_category_men = "1,2";
        $seat_category_arr = explode(",", $seat_category_men);
        $period_all_report = "wp[$wp_min => $wp_max] tp[1,2] [$wbYperiodCountReport]";
        foreach ($seat_category_arr as $seat_categ) {
            for ($weekPeriod = $wp_min; $weekPeriod <= $wp_max; $weekPeriod++) {
                for ($typePeriod = 1; $typePeriod <= 2; $typePeriod++) {
                    if ($typePeriod == 2) {
                        $yperiodList = $wbYperiodList;
                    } else {
                        $yperiodList = [0 => null];
                    }
                    foreach ($yperiodList as $yperiodItemId => $yperiodItem) {
                        $price_report_arr[] = "-----------------------------------------------------------------------";
                        // calculer le prix de base d un seat selon les params
                        list($seatBasePrice, $seatBasePriceReport) = $this->calcSeatBasePrice('value', $weekPeriod, $typePeriod, $yperiodItemId, true);
                        $price_report_arr[] = "  سعر تكلفة المقعد : $seatBasePrice ريال for settings[wp=$weekPeriod, tp=$typePeriod, yp=$yperiodItemId]";
                        $price_report_arr[] = $seatBasePriceReport;
                        $ttsprObj = TravelTemplateSeatPricing::loadByMainIndex($this->id, $seat_categ, $weekPeriod, $typePeriod, $yperiodItemId, $create_obj_if_not_found = true);
                        $price_report_arr[] = "حساب سعر المقعد للسياق التالي : " . $ttsprObj->getDisplay($lang);
                        if ($ttsprObj->is_new) {
                            $ttsprCount++;
                        } else $ttsprCountUpdate++;

                        if ($ttsprObj->is_new or $reset_all) {
                            // add supplement for seat category
                            $branchSeatPriceObj = BranchSeatPrice::loadByMainIndex($workBranchObj->id, $seat_categ);
                            $seat_auppl = floatval($branchSeatPriceObj ? $branchSeatPriceObj->getVal("supp_pct") : 0);
                            $price_report_arr[] = "  نسبة زيادة المقعد : $seat_auppl % ";

                            $seatCategorizedBasePrice = (1 + $seat_auppl / 100) * $seatBasePrice;
                            $price_report_arr[] = "  سعر صنف المقعد : $seatCategorizedBasePrice ريال ";
                            // get benefit rules
                            $travel_level_enum = $this->getVal("travel_level");
                            list($err, $info, $travelProgramObj, $travel_duration) = $this->genereMyTravelProgram();

                            $benifit_pct = $workBranchObj->getWorkBenifit($travel_level_enum, $travelProgramObj->getId(), $travel_duration, $weekPeriod, $typePeriod, $yperiodItemId);
                            $price_report_arr[] = "  نسبة ربح الشركة : $benifit_pct % ";
                            // apply benefit rules
                            $price_with_benefit = round((1 + $benifit_pct / 100.0) * $seatCategorizedBasePrice);
                            $price_report_arr[] = "  السعر بعد ربح الشركة : $price_with_benefit ريال ";

                            $ttsprObj->set("price", $price_with_benefit);
                            $ttsprObj->commit();
                        }
                    }
                }
            }
        }

        $price_report = implode("<br>\n", $price_report_arr);

        return array("", " بحمد الله التقرير كالتالي <br>\n
        الفترات والمواسم : $period_all_report <br>\n
        $ttsprCountUpdate موجودة مسيقا <br>\n
        $ttsprCount تسعيرة جديدة تم انشاؤها.<br>\n
        تم الاعتماد في حساب الأسعار على التفاصيل التالية <br>\n
        $price_report
        الرجاء مراجعة السعر واعتماده للرحلات القادمة");
    }

    public function updateSakanPricing($lang = "ar")
    {
        $workBranchObj = $this->het("work_branch_id");
        $wbYperiodList = $workBranchObj->get("yperiodList");

        $errors_arr = [];
        $infos_arr = [];

        $ttsprCount = 0;
        $ttsprCountUpdate = 0;
        list($wp_min, $wp_max) = $this->myWeekPeriod();
        for ($roombed_enum = 1; $roombed_enum <= 6; $roombed_enum++) {
            for ($weekPeriod = $wp_min; $weekPeriod <= $wp_max; $weekPeriod++) {
                for ($typePeriod = 1; $typePeriod <= 2; $typePeriod++) {
                    if ($typePeriod == 2) {
                        $yperiodList = $wbYperiodList;
                    } else {
                        $yperiodList = [0 => null];
                    }
                    foreach ($yperiodList as $yperiodItemId => $yperiodItem) {
                        $ttsprObj = TravelTemplateSakanPricing::loadByMainIndex($this->id, $roombed_enum, $weekPeriod, $typePeriod, $yperiodItemId, $create_obj_if_not_found = true);
                        if ($ttsprObj->is_new) $ttsprCount++;
                        else $ttsprCountUpdate++;
                        if (true) {
                            list($price_avg, $price_avg_error, $price_avg_info) = $this->calcPriceOf($roombed_enum, $weekPeriod, $typePeriod, $yperiodItemId, $round_base = 1);
                            if (!$price_avg_error) {
                                $ttsprObj->set("price", $price_avg);
                                $ttsprObj->commit();
                            } else $errors_arr[] = $price_avg_error;

                            if ($price_avg_info) $infos_arr[] = $price_avg_info;
                        }
                    }
                }
            }
        }

        $infos_arr[] = "بحمد الله : ";
        $infos_arr[] = "$ttsprCountUpdate تسعيرة سابقة تم العثور عليها";
        $infos_arr[] = "$ttsprCount تسعيرة جديدة تم انشاؤها";
        $infos_arr[] = "الرجاء مراجعة السعر واعتماده للرحلات القادمة";

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    public function reorderTrips($lang = "ar")
    {
        $travelTemplateTripList = $this->get("travelTemplateTripList");

        $order = 1;
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            $travelTemplateTripItem->setOrder($order);
            $travelTemplateTripItem->commit();
            $order++;
        }

        return array("", "");
    }

    public function getTripByOrder($order)
    {
        $tr_temp_id = $this->getId();
        return TravelTemplateTrip::loadByMainIndex($tr_temp_id, $order, $create_obj_if_not_found = false);
    }

    public function getLastTrip()
    {
        $trips_nb = intval($this->getVal("trips_nb"));
        return $this->getTripByOrder($trips_nb);
    }

    public function genereTrips($lang = "ar")
    {
        $this->reorderTrips();
        $tr_temp_id = $this->getId();
        $trips_nb = intval($this->getVal("trips_nb"));
        $log_arr = array();

        $tttObj = new TravelTemplateTrip();
        $tttObj->deleteWhere("travel_template_id = $tr_temp_id and trip_num > $trips_nb");



        for ($i = 1; $i <= $trips_nb; $i++) {
            $ttt = TravelTemplateTrip::loadByMainIndex($tr_temp_id, $i, $create_obj_if_not_found = true);
            list($err, $log0) = $ttt->setOrder($i);
            $log_arr[] = $log0;
            if ($err) return array("السفرة $i :      " . $err, "");
            $ttt->commit();
        }

        $this->updateMyTravelPeriod();

        $log = implode("\n<br>", $log_arr);

        return array("", "$log \n<br> $trips_nb trips done");
    }

    public function calcNext_travel_gdate()
    {
        if (!$this->next_travel_date) {
            $tr = new Travel();
            $this_id = $this->getId();
            $tr->select("travel_template_id", $this_id);
            $tr->select("active", "Y");
            $today = date("Y-m-d");
            $tr->where("travel_gdate > '$today'");

            $this->next_travel_date = $tr->func("min(travel_gdate)");
        }
        return $this->next_travel_date;
    }

    public function getLastGeneratedTravelDate($reset_future = true)
    {
        $hijri_current_date = AfwDateHelper::currentHijriDate();
        $file_dir_name = dirname(__FILE__);
        $last_travel_date = "";
        if (!$reset_future) {
            $tr = new Travel();
            $this_id = $this->getId();
            $tr->select("travel_template_id", $this_id);
            $tr->select("active", "Y");
            $last_travel_date = $tr->func("max(travel_date)");
        }
        // global $the_last_sql;
        // throw new AfwRuntimeException("last_travel_date($this_id)=".$last_travel_date." the_last_sql=$the_last_sql, tr=".var_export($tr,true));
        if (!$last_travel_date) $last_travel_date = $this->getVal("first_travel_date");

        return $last_travel_date;
    }

    public function calcCode()
    {
        $work_branch_id = $this->getVal("work_branch_id");
        if (!$work_branch_id) throw new AfwRuntimeException("for a Travel Template work_branch_id should not be empty");
        $woObj = $this->het("work_branch_id");
        if ((!$woObj) or $woObj->isEmpty()) throw new AfwRuntimeException("for a Travel Template work branch object not found");

        $code = $woObj->calcCode() . "-" . ($this->getId() + 100);

        return $code;
    }

    public function genereNextTravels($lang = "ar", $nb_days_future = 0, $reset_previous_generation = false)
    {
        $hijri_current_date = AfwDateHelper::currentHijriDate();

        $this_disp = $this->getDisplay($lang);
        $lastTripObj = $this->getLastTrip();
        if (!$lastTripObj) return array("النموذج $this_disp غير جاهز : يجب أولا انشاء السفرات القصيرة بشكل صحيح", "");

        $this_id = $this->getId();
        $trv = new Travel();

        // أول رحلة للتوليد ستكون بتاريخ :
        $first_travel_date = $this->getVal("first_travel_date");
        if ($first_travel_date < $hijri_current_date) {
            return array("first_travel_date is in the past", "");
        }

        // نقوم بتعطيل الرحلات المولدة سابقا للفترة التي سنولد عليها 
        // مادامت في حالة اعداد ولم يبدأ الحجز عليها

        $trv->logicDelete($commit = true, $only_me = false, $where_clause = "travel_date >='$first_travel_date' and travel_template_id = $this_id and active='Y' and (travel_status_id is null or travel_status_id in (0," . self::$TRAVEL_STATUS_PREPARE . "))");

        $work_branch_id = $this->getVal("work_branch_id");
        if (!$work_branch_id) return array("company not defined", "");
        $woObj = $this->het("work_branch_id");

        // تكرار الرحلة
        $tfrequency_enum = $this->getVal("tfrequency_enum");
        // مثلا اسبوعيا ==> $tfrequency_days = 7 
        // شهريا   ==> $tfrequency_days = 30 etc..
        $tfrequency_days = $this->convert_tfrequency_to_days($tfrequency_enum);

        // عدد الأيام السابقة لتنظيم الرحلات
        $nb_days_anticipate = $woObj->getVal("nb_days_anticipate");

        // should be dynamic depending on tarif-package of company
        $max_nb_days_anticipate_by_tarif = 20;
        if ($nb_days_anticipate > $max_nb_days_anticipate_by_tarif) $nb_days_anticipate = $max_nb_days_anticipate_by_tarif;

        // في حال الرحلات المتباعدة التكرار مثلا سنويا
        // خذ عدد أيام سابقة لتنظيم الرحلة = مرتين ايام مدة التكرار
        if ($nb_days_anticipate < $tfrequency_days) {
            $nb_days_anticipate = 2 * $tfrequency_days;
        }
        $nb_days_future_explain = "";
        // $nb_days_future طول الفترة التي سنولد عليها الرحلات (الوحدة = يوم)
        if (!$nb_days_future) {

            // حساب طول الفترة التي سنولد عليها الرحلات (الوحدة = يوم)
            if ($woObj) {
                // عدد الرحلات المنظمة مسبقا
                $wo_nb_travel_anticipate = $woObj->getVal("nb_travel_anticipate") + 1;
                if ($wo_nb_travel_anticipate < 3) $wo_nb_travel_anticipate = 3;

                // should be dynamic depending on tarif-package of company
                $wo_nb_travel_anticipate_by_tarif = 6;
                if ($wo_nb_travel_anticipate > $wo_nb_travel_anticipate_by_tarif) $wo_nb_travel_anticipate = $wo_nb_travel_anticipate_by_tarif;

                $nb_days_future = $wo_nb_travel_anticipate * $tfrequency_days;
                $nb_days_future_explain .= "nb_travel_anticipate=$wo_nb_travel_anticipate * frequency_days=$tfrequency_days";
            }

            // اذا تجاوزت الفترة الحد المسموح به نخفض المدة إلى الحد المسموح به
            if ($nb_days_future > $nb_days_anticipate) {
                $nb_days_future = $nb_days_anticipate;
                $nb_days_future_explain .= "<br>\n nb_days_future can't be more than nb_days_anticipate = $nb_days_anticipate, set it to $nb_days_anticipate";
            }


            if (!$nb_days_future) {
                $nb_days_future = $tfrequency_days + 5;
                $nb_days_future_explain .= "<br>\n nb_days_future not defined => set = tfrequency_days=$tfrequency_days +5 = $nb_days_future";
            }
        }

        $travel_template_name_ar = $this->getVal("name_ar");
        $travel_template_name_en = $this->getVal("name_en");
        $travel_template_code = $this->getVal("travel_template_code");



        // حساب آخر يوم في فترة التوليد 
        $last_travel_date = AfwDateHelper::shiftHijriDate("", $nb_days_future);

        $last_travel_date_explain = "today + $nb_days_future : ($nb_days_future_explain)";
        //throw new AfwRuntimeException("first_travel_date = this->getLastGeneratedTravelDate() = $first_travel_date, last_travel_date = add_x_days_to_hijridate($hijri_current_date,$nb_days_future) = $last_travel_date");
        $travelTemplateTripList = $this->get("travelTemplateTripList");

        $planned_start_time = "";
        $planned_end_time   = "";

        // loop ti take first departure_time and last arrival_time from trips
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            if (!$planned_start_time) $planned_start_time = $travelTemplateTripItem->getVal("departure_time");
            $planned_end_time = $travelTemplateTripItem->getVal("arrival_time");
        }

        if ($tfrequency_enum == 1) {
            $step_system = "GREG";
            $step_days = 1;
            $step_months = 0;
            $step_years = 0;
        } elseif ($tfrequency_enum == 2) {
            $step_system = "GREG";
            $step_days = 7;
            $step_months = 0;
            $step_years = 0;
        } elseif ($tfrequency_enum == 3) {
            $step_system = "GREG";
            $step_days = 0;
            $step_months = 1;
            $step_years = 0;
        } elseif ($tfrequency_enum == 4) {
            $step_system = "GREG";
            $step_days = 0;
            $step_months = 0;
            $step_years = 1;
        } elseif ($tfrequency_enum == 5) {
            $step_system = "HIJRI";
            $step_days = 0;
            $step_months = 1;
            $step_years = 0;
        } elseif ($tfrequency_enum == 6) {
            $step_system = "HIJRI";
            $step_days = 0;
            $step_months = 0;
            $step_years = 1;
        } else {
            throw new AfwRuntimeException("genereNextTravels : unknown tfrequency_enum=$tfrequency_enum");
        }

        if (($step_system == "HIJRI") and ($step_days == 0)) {

            $period_arr = AfwDateHelper::genereHijriDates($first_travel_date, $last_travel_date, $step_months, $step_years, $calc_greg = true, $gen_desc = false);
            // <= 1 : we consider empty if one future date only is generated because
            // the last one is just to compute next travel date not to be generated
            if (count($period_arr) <= 1) {
                // this only for admin debugg
                $gen_err = "";
                $log = "";
                $objme = AfwSession::getUserConnected();
                if ($objme and $objme->isAdmin()) $log = "<!-- generated period is empty : genereHijriDates(first_travel_date=$first_travel_date,last_travel_date=$last_travel_date($last_travel_date_explain), step_months=$step_months, step_years=$step_years, calc_greg=true, gen_desc=false) period_arr=" . var_export($period_arr, true) . " -->";

                return array($gen_err, "جميع الرحلات محدثة لا يوجد تحديث متاح. في حال تريد إعادة تحديث بعض الرحلات التي سبق انشاؤها يجب اعادة تاريخ الرحلة القادمة (الخطوة 1. بيانات الرحلة) إلى التاريخ الذي انطلاقا منه تريد اعادة توليد الرحلات $log");
            }
        } else {
            $period_arr = AfwDateHelper::genereHijriPeriod($first_travel_date, $last_travel_date, $we_arr = array(6, 7), $system = "HIJRI", $step_days, $step_months, $step_years, $calc_greg = true);
            // <= 1 : we consider empty if one future date only is generated because
            // the last one is just to compute next travel date not to be generated
            if (count($period_arr) <= 1) {
                // this only for admin debugg        
                $gen_err = "";
                $log = "";
                $objme = AfwSession::getUserConnected();
                if ($objme and $objme->isAdmin()) $log = "<!-- generated period is empty : genereHijriPeriod(first_travel_date=$first_travel_date,last_travel_date=$last_travel_date($last_travel_date_explain),we_arr=array(6,7), system=HIJRI, step_days=$step_days, step_months=$step_months, step_years=$step_years, calc_greg=true) period_arr=" . var_export($period_arr, true) . " -->";

                return array($gen_err, "جميع الرحلات محدثة لا يوجد تحديث متاح. في حال تريد إعادة تحديث بعض الرحلات التي سبق انشاؤها يجب اعادة تاريخ الرحلة القادمة (الخطوة 1. بيانات الرحلة) إلى التاريخ الذي انطلاقا منه تريد اعادة توليد الرحلات $log");
            }
        }

        $nb_ins = 0;
        $nb_upd = 0;
        $err_arr = array();
        $info_arr = array();
        /*
            list($err1, $inf1) = $this->genere BusProgramsAndPricings($lang);
            if($err1) $err_arr[] = $err1;
            if($inf1) $info_arr[] = $inf1;
            */
        if (count($period_arr) > 10) {
            throw new AfwRuntimeException("big period_arr [hijri_current_date=$hijri_current_date] for first_travel_date=$first_travel_date last_travel_date=$last_travel_date <br>\n " . var_export($period_arr, true));
        }

        $period_num = 1;
        foreach ($period_arr as $period_row) {
            $travel_date = $period_row["hdate"];
            $travel_gdate = $period_row["greg"];
            if ($travel_date >= $hijri_current_date) {
                $total_nb_days = intval($lastTripObj->getVal("arrival_day")) - 1;
                $return_gdate = AfwDateHelper::shiftGregDate($travel_gdate, $total_nb_days);
                $return_date = AfwDateHelper::shiftHijriDate($travel_date, $total_nb_days);

                $trObj = Travel::loadByMainIndex(
                    $work_branch_id,
                    $this->id,
                    $travel_gdate,
                    $travel_date,
                    $travel_template_name_ar,
                    $travel_template_name_en,
                    $return_date,
                    $return_gdate,
                    $planned_start_time,
                    $planned_end_time,
                    self::$TRAVEL_STATUS_PREPARE,
                    $create_obj_if_not_found = true
                );

                $last_generated_travel_date = $travel_date;

                if ($trObj->is_new) {
                    $nb_ins++;
                    $info_arr[] = sprintf($this->tm("for date %s [%s] a travel has been created with id = %d"), $travel_date, $travel_gdate, $trObj->getId());
                } else {
                    $nb_upd++;
                    $info_arr[] = sprintf($this->tm("for date %s [%s] a travel has been updated with id = %d"), $travel_date, $travel_gdate, $trObj->getId());
                }

                if ($trObj->is_new or $reset_previous_generation) {
                    /* if ($period_num == 1) {
                        list($err00, $inf00) = $trObj->genereMyTravelStations($lang);
                        if ($err00) $err_arr[] = $err00;
                    }*/

                    list($err01, $inf01) = $trObj->resetEstimatedTravelersNb($lang);
                    if ($err01) $err_arr[] = $err01;
                    list($err11, $inf11) = $trObj->genereMyBuses($lang);
                    if ($err11) $err_arr[] = $err11;
                    list($err22, $inf22) = $trObj->genereMyHotelsAndRooms($lang);
                    if ($err22) $err_arr[] = $err22;
                }

                $trObj->set("start_place", $this->getVal("start_place"));
                $trObj->set("start_location", $this->getVal("start_location"));
                $trObj->set("arrival_place", $this->getVal("arrival_place"));
                $trObj->set("arrival_location", $this->getVal("arrival_location"));
                $trObj->set("full_residence", $this->getVal("full_residence"));

                // $trObj->set("sci_id", 286);
                $trObj->resetEstimatedTravelersNb($lang, $commit = false);
                $trObj->commit();
                $trObj->bootstrapMe($lang);

                $period_num++;
            }
        }

        $next_travel_date = AfwDateHelper::shiftPeriodHijriDate($last_generated_travel_date, $step_days, $step_months, $step_years);

        $this->set("first_travel_date", $next_travel_date);
        $this->commit();

        list($clean_error, $clean_information) = $this->cleanBadGeneratedTravels();
        if ($clean_error) {
            $err_arr[] = "انتهى تحديث الرحلات ";
            $err_arr[] = "---------------------------------------------------- ";
            $err_arr[] = "بداية استبعاد الرحلات الغير ملائمة ...";
            $err_arr[] = $clean_error;
        } else {
            $info_arr[] = $clean_information;
        }
        $info_arr[] = "$nb_ins " . $this->tm("new travel(s) inserted", $lang);
        $info_arr[] = "$nb_upd " . $this->tm("existing travel(s) updated", $lang);
        $info_arr[] = $this->tm("period of generation", $lang) . " : [$first_travel_date &larr; $last_travel_date] ";

        return AfwFormatHelper::pbm_result($err_arr, $info_arr);
    }

    public function afterUpdate($id, $fields_updated, $disableAfterCommitDBEvent = false)
    {
        if (in_array("first_travel_date", $fields_updated)) {
            list($clean_error, $clean_information) = $this->cleanBadGeneratedTravels();
            if ($clean_error) $_SESSION["warning"] .= $clean_error . "<br>";
            if ($clean_information) $_SESSION["success"] .= $clean_information . "<br>";
        }
    }

    public function cleanBadGeneratedTravels($lang = "ar")
    {
        $this_id = $this->getId();

        $trv2 = new Travel();


        $badTravel = "(active='N' and (travel_status_id is null or travel_status_id in (0," . self::$TRAVEL_STATUS_PREPARE . ")))";
        $next_travel_date = $this->getVal("first_travel_date");
        $tooFutureTravel = "(travel_date >= '$next_travel_date')";

        $whereOfBadGeneratedTravels = "travel_template_id = $this_id and ($badTravel or $tooFutureTravel)";

        list($success, $delete_blocked_reasons, $ObjectsToDeleteListCount, $ObjectsToDeleteList) = AfwSqlHelper::deleteOneByOneWhere($trv2, $whereOfBadGeneratedTravels);
        $error = "";
        $information = "";
        if ($success) {
            $information = "$ObjectsToDeleteListCount من الرحلات الغير ملائمة تم استبعادها";
        } else {
            $error = "بعض الرحلات الغير ملائمة للتعديلات الأخيرة لم نتمكن من استبعادها والأسباب كما يلي : <br>";
            $error .= implode("\n<br>", $delete_blocked_reasons);
        }

        return array($error, $information);
    }


    public function fld_CREATION_USER_ID()
    {
        return "created_by";
    }

    public function fld_CREATION_DATE()
    {
        return "created_at";
    }

    public function fld_UPDATE_USER_ID()
    {
        return "updated_by";
    }

    public function fld_UPDATE_DATE()
    {
        return "updated_at";
    }

    public function fld_VALIDATION_USER_ID()
    {
        return "validated_by";
    }

    public function fld_VALIDATION_DATE()
    {
        return "validated_at";
    }

    public function fld_VERSION()
    {
        return "version";
    }

    public function fld_ACTIVE()
    {
        return  "active";
    }

    public function isTechField($attribute)
    {
        return (($attribute == "created_by") or ($attribute == "created_at") or ($attribute == "updated_by") or ($attribute == "updated_at") or ($attribute == "validated_by") or ($attribute == "validated_at") or ($attribute == "version"));
    }


    public function beforeDelete($id, $id_replace)
    {
        $server_db_prefix = AfwSession::currentDBPrefix();

        if ($id) {
            if ($id_replace == 0) {
                // FK part of me - not deletable 
                // btb.travel-برنامج الرحلة	travel_template_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("delete from ${server_db_prefix}btb.travel where travel_template_id = '$id' and active='N'");
                $obj = new Travel();
                $obj->where("travel_template_id = '$id'");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Travels(s) as Travel template";
                    return false;
                }


                // FK part of me - deletable 
                // btb.travel_template_trip-برنامج الرحلة	travel_template_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("delete from ${server_db_prefix}btb.travel_template_trip where travel_template_id = '$id' ");


                // FK not part of me - replaceable 



                // MFK

            } else {
                // FK on me 
                // btb.travel-برنامج الرحلة	travel_template_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.travel set travel_template_id='$id_replace' where travel_template_id='$id' ");
                // btb.travel_template_trip-برنامج الرحلة	travel_template_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.travel_template_trip set travel_template_id='$id_replace' where travel_template_id='$id' ");


                // MFK


            }
            return true;
        }
    }

    public function calcPriceOf($room_size, $week_period_enum, $period_type_enum, $yperiod_id, $round_base = 1)
    {
        if (!$this->containResidence()) return 0.0;
        $taux_diff_acceptable = 0.15;
        $min_price_acceptable = 10.0 * $room_size;
        $total_avg_prices = 0;
        $price_by_trip_arr = [];
        $nb_hotels = intval($this->getVal("trips_nb")) - 1;
        for ($i = 1; $i <= $nb_hotels; $i++) {
            $max_price = 0;
            $min_price = 9999999;
            $total_prices = 0;
            $nb_prices = 0;
            $price = 0.0;
            $hotel_ids = trim($this->getVal("city${i}_hotel_mfk"), ",");
            $hotel_arr = explode(",", $hotel_ids);
            foreach ($hotel_arr as $hotel_id) {
                list($found_case, $price) = Hotel::getHotelPrice($hotel_id, $room_size, $week_period_enum, $period_type_enum, $yperiod_id);
                if ($price and ($price != "PRICE_NOT_FOUND") and ($price > $min_price_acceptable)) {
                    $total_prices += $price;
                    $nb_prices++;
                    if ($price > $max_price) $max_price = $price;
                    if ($price < $min_price) $min_price = $price;
                }
            }

            $price_avg = $nb_prices ? $total_prices / $nb_prices : 0.0;

            $city_name = $this->printAttribute("city${i}_id", "en");

            if ($max_price > 0) {
                $diff_pct = abs($max_price - $price_avg) / $max_price;
                if ($diff_pct > $taux_diff_acceptable) {
                    return [0.0, "For This travel template, context[beds=$room_size, we=$week_period_enum, pt=$period_type_enum, yp=$yperiod_id] prices of hotels ($hotel_ids) for trip $i in city $city_name are not homogenious, too much difference [$min_price SAR, $max_price SAR] for same program", ""];
                } else {
                    $price_by_trip_arr[$i] = $price_avg;
                    $total_avg_prices += $price_avg;
                }
            } else return [0.0, "For This travel template, context[beds=$room_size, we=$week_period_enum, pt=$period_type_enum, yp=$yperiod_id] no pricing of hotels ($hotel_ids) for trip $i in city $city_name", ""];
        }

        $the_price = round($round_base * $total_avg_prices / $nb_hotels) / $round_base;

        $the_report = "$the_price = round($round_base * $total_avg_prices / $nb_hotels) / $round_base : price_by_trip_arr = " . var_export($price_by_trip_arr, true);

        return [$the_price, "", $the_report];
    }


    public function attributeIsApplicable($attribute)
    {
        for ($i = 1; $i <= 3; $i++) {
            if (($attribute == "city${i}_hours_nb")
                or ($attribute == "city${i}_id")
                or ($attribute == "distance_c${i}")
                // /*::ro-ad or ($attribute == "ro-ad${i}_id")
                // /*::ro-ad or ($attribute == "ro-ad${i}_station_mfk")
            ) {
                return (intval($this->getVal("trips_nb")) > $i);
            }
        }

        for ($i = 1; $i <= 3; $i++) {
            if ($attribute == "city${i}_hotel_mfk") {
                return ($this->containResidence() and (intval($this->getVal("trips_nb")) > $i));
            }
        }


        if ($attribute == "distance_return") return (intval($this->getVal("trips_nb") > 2));

        if ($attribute == "sakanPricingList") return $this->containResidence();


        return true;
    }


    public function getFormuleResult($attribute, $what = 'value')
    {
        global $server_db_prefix, $images;


        $work_branch_id = $this->getVal("work_branch_id");
        if ($work_branch_id) $woObj = $this->het("work_branch_id");
        else $woObj = null;

        switch ($attribute) {

            case "city_mfk":
                if ($woObj) return $woObj->getVal("city_mfk");
                else return "";
                break;

            case "last_city_id":
                $last_trip_dep_city_num = $this->lastTripCityNum();
                if ($last_trip_dep_city_num <= 0) return 0;
                return $this->getVal("city{$last_trip_dep_city_num}_id");

                break;


            default:
                $methodFormule = "calc" . ucfirst($attribute);
                return $this->$methodFormule();
                break;
        }
    }


    public function getCityTripNum($city_id)
    {
        if ($city_id == $this->getVal("city1_id")) return 1;
        if ($city_id == $this->getVal("city2_id")) return 2;
        if ($city_id == $this->getVal("city3_id")) return 3;

        return 0;
    }

    public function lastTripCityNum()
    {
        $num = intval($this->getVal("trips_nb")) - 1;
        if ($num < 0) $num = 0;

        return $num;
    }

    public function lastTripCityId()
    {
        $last_trip_dep_city_num = $this->lastTripCityNum();
        if ($last_trip_dep_city_num > 0) $last_city = $this->getVal("city" . $last_trip_dep_city_num . "_id");
        else $last_city = 0;

        return $last_city;
    }

    /**
     * @param string $attribute
     */
    public function getAttributeLabel($attribute, $lang = 'ar', $short = false, $AIT = true)
    {
        if ($attribute == "distance_c1") {
            list($depart_city, $link) = $this->displayAttribute("depart_city_id", false, $lang);
            list($city1, $link) = $this->displayAttribute("city1_id", false, $lang);

            return "المسافة بين " . $depart_city . " و" . $city1;
        }

        if ($attribute == "road1_id") {
            list($depart_city, $link) = $this->displayAttribute("depart_city_id", false, $lang);
            list($city1, $link) = $this->displayAttribute("city1_id", false, $lang);

            return "الطريق من " . $depart_city . " إلى " . $city1;
        }

        if ($attribute == "road1_station_mfk") {
            $roadObj = $this->het("road1_id");
            if ($roadObj) $road_name = $roadObj->getDisplay($lang);

            return "محطات التوقف " . $road_name;
        }

        if ($attribute == "city1_hours_nb") {
            list($city1, $link) = $this->displayAttribute("city1_id", false, $lang);

            return "مدة الإقامة في " . $city1;
        }

        if ($attribute == "city1_hotel_mfk") {
            list($city1, $link) = $this->displayAttribute("city1_id", false, $lang);

            return "الفنادق في " . $city1;
        }

        if ($attribute == "distance_c2") {
            list($city1, $link) = $this->displayAttribute("city1_id", false, $lang);
            list($city2, $link) = $this->displayAttribute("city2_id", false, $lang);

            return "المسافة بين " . $city1 . " و" . $city2;
        }

        if ($attribute == "road2_id") {
            list($city1, $link) = $this->displayAttribute("city1_id", false, $lang);
            list($city2, $link) = $this->displayAttribute("city2_id", false, $lang);

            return "الطريق من " . $city1 . " إلى " . $city2;
        }

        if ($attribute == "road2_station_mfk") {
            $roadObj = $this->het("road2_id");
            if ($roadObj) $road_name = $roadObj->getDisplay($lang);

            return "محطات التوقف " . $road_name;
        }

        if ($attribute == "city2_hours_nb") {
            list($city2, $link) = $this->displayAttribute("city2_id", false, $lang);

            return "مدة الإقامة في " . $city2;
        }

        if ($attribute == "city2_hotel_mfk") {
            list($city2, $link) = $this->displayAttribute("city2_id", false, $lang);

            return "الفنادق في " . $city2;
        }

        if ($attribute == "distance_c3") {
            list($city2, $link) = $this->displayAttribute("city2_id", false, $lang);
            list($city3, $link) = $this->displayAttribute("city3_id", false, $lang);

            return "المسافة بين " . $city2 . " و" . $city3;
        }

        if ($attribute == "road3_id") {
            list($city2, $link) = $this->displayAttribute("city2_id", false, $lang);
            list($city3, $link) = $this->displayAttribute("city3_id", false, $lang);

            return "الطريق من " . $city2 . " إلى " . $city3;
        }

        if ($attribute == "road3_station_mfk") {
            $roadObj = $this->het("road3_id");
            if ($roadObj) $road_name = $roadObj->getDisplay($lang);

            return "محطات التوقف " . $road_name;
        }

        if ($attribute == "city3_hours_nb") {
            list($city3, $link) = $this->displayAttribute("city3_id", false, $lang);

            return "مدة الإقامة في " . $city3;
        }

        if ($attribute == "city3_hotel_mfk") {
            list($city3, $link) = $this->displayAttribute("city3_id", false, $lang);

            return "الفنادق في " . $city3;
        }

        if ($attribute == "distance_return") {
            $last_trip_dep_city_num = $this->lastTripCityNum();

            list($depart_city, $link) = $this->displayAttribute("depart_city_id", false, $lang);
            if ($last_trip_dep_city_num > 0) {
                list($city, $link) = $this->displayAttribute("city" . $last_trip_dep_city_num . "_id", false, $lang);
            } else {
                $city = "مدينة غير محددة";
            }


            return "المسافة بين " . $city . " و" . $depart_city;
        }

        if ($attribute == "road_return_id") {
            $last_trip_dep_city_num = $this->lastTripCityNum();

            list($depart_city, $link) = $this->displayAttribute("depart_city_id", false, $lang);
            if ($last_trip_dep_city_num > 0) {
                list($city, $link) = $this->displayAttribute("city" . $last_trip_dep_city_num . "_id", false, $lang);
            } else {
                $city = "مدينة غير محددة";
            }

            return "الطريق من " . $city . " إلى " . $depart_city;
        }

        if ($attribute == "road_return_station_mfk") {
            $roadObj = $this->het("road_return_id");
            if ($roadObj) $road_name = $roadObj->getDisplay($lang);

            return "محطات التوقف " . $road_name;
        }

        if (($attribute == "city1_id") and ($this->getVal("trips_nb") == 2)) {
            return "مدينة الوصول";
        }


        return $this->translate($attribute, $lang);
    }




    public function beforeMaj($id, $fields_updated)
    {
        $file_dir_name = dirname(__FILE__);
        $trips_nb = intval($this->getVal("trips_nb"));

        if ($trips_nb < 2) $trips_nb = 2;
        if ($trips_nb > 4) $trips_nb = 4;
        $this->set("trips_nb", $trips_nb);

        /*::ro-ad
        $road_name = Road::$DEFAULT_ROAD_NAME;

        $depart_city = $this->getVal("depart_city_id");
        $city1       = $this->getVal("city1_id");
        $city2       = $this->getVal("city2_id");
        $city3       = $this->getVal("city3_id");

        $last_city       = $this->lastTripCityId();

        
        if ($depart_city and $city1 and ($trips_nb > 1)) Ro-ad::setRoadInfos($road_name, $depart_city, $city1, $this->getVal("distance_c1"));
        if ($city1 and $city2 and ($trips_nb > 2)) Ro-ad::setRoadInfos($road_name, $city1,       $city2, $this->getVal("distance_c2"));
        if ($city2 and $city3 and ($trips_nb > 3)) Ro-ad::setRoadInfos($road_name, $city2,       $city3, $this->getVal("distance_c3"));
        if ($last_city and $depart_city and ($trips_nb > 1)) Ro-ad::setRoadInfos($road_name, $last_city, $depart_city, $this->getVal("distance_return"));

        
        if (!$this->getVal("distance_c1")) {
            if ($depart_city and $city1) {
                $ro-ad = Road::loadByMainIndex($road_name, $depart_city, $city1, $create_obj_if_not_found = true);
                if ($ro-ad) $this->set("distance_c1", $ro-ad->getVal("distance"));
            }
        }

        if (($trips_nb > 2) and (!$this->getVal("distance_c2"))) {
            if ($depart_city and $city1) {
                $ro-ad = Road::loadByMainIndex($road_name, $city1, $city2, $create_obj_if_not_found = true);
                if ($ro-ad) $this->set("distance_c2", $ro-ad->getVal("distance"));
            }
        }

        if (($trips_nb > 3) and (!$this->getVal("distance_c3"))) {
            if ($depart_city and $city1) {
                $ro-ad = Road::loadByMainIndex($road_name, $city2, $city3, $create_obj_if_not_found = true);
                if ($ro-ad) $this->set("distance_c3", $ro-ad->getVal("distance"));
            }
        }

        if (!$this->getVal("distance_return")) {
            if ($depart_city and $city1) {
                $ro-ad = Road::loadByMainIndex($road_name, $last_city, $depart_city, $create_obj_if_not_found = true);
                if ($ro-ad) $this->set("distance_return", $ro-ad->getVal("distance"));
            }
        }*/


        return true;
    }

    /*
    public function getTotalTimeOfRoadStations($distance, $trip = "")
    {
        if (!$trip) $tt = 15 + $distance * 0.07;
        else {
            $stationList = $this->get("ro-ad${trip}_station_mfk");
            $tt = count($stationList) * 10.0;  // حمام - بقالة الخ
            $tt +=  20.0;   // صلاة
            $tt +=  20.0;   // طعام
        }

        if ($tt < 40.0) $tt = 40.0;


        return $tt;
    }*/

    public function getTotalTimeOfRoadStations($distance, $trip = "")
    {
        return 40.0;
    }

    public function needBusFinalSelection()
    {
        return $this->sureIs("need_final_selection");
    }


    public function genereBusList($lang = "ar")
    {
        $bus_category_enum = $this->getVal("bus_category_enum");
        if ($bus_category_enum == 2) {
            throw new AfwBusinessException($this->tm("The auto-generation of vehicles for this category of vehicle is not implemented yet", $lang));
        }
        $work_branch_id = $this->getVal("work_branch_id");
        $bus_id = $this->getVal("example_bus_id");

        $busTemplateObj = $this->het("bus_template_id");

        if (!$busTemplateObj) return array($this->translateMessage("can not update buses, the bus template is not defined", $lang), "");

        $busList = array();

        /**
         * @var Bus $busExampleObj
         */
        $busExampleObj = $this->het("example_bus_id");

        if ($busExampleObj) {
            $nb_seats_source = $busExampleObj->getDisplay($lang);
            $nb_seats = intval($busExampleObj->getVal("nb_seats"));
        } elseif ($busTemplateObj) {
            $nb_seats_source = $busTemplateObj->getDisplay($lang);
            $nb_seats = intval($busTemplateObj->getVal("nb_seats"));
        } else return array($this->translateMessage("can not genere buses, the bus template or example are not defined", $lang), "");

        if (!$nb_seats) return array($this->translateMessage("can not genere buses, the source below : have not seat number", $lang) . ":<br> $nb_seats_source", "");

        $travel_template_id = $this->getId();
        $travelers_nb = intval($this->getVal("travelers_nb"));
        $log_arr = array();


        // already there :
        $travelTemplateBusCount = $this->getRelation("travelTemplateBusList")->count();
        $taux = 1.3; // on genere un peu plus mieux que moins
        $required_nb_buses = round(($travelers_nb / $nb_seats) * $taux);
        $bus_nb = $required_nb_buses - $travelTemplateBusCount;
        $new_instance_nb = round($bus_nb / 2);
        if (!$new_instance_nb) $new_instance_nb = $bus_nb;
        $log_arr[] = "عدد المركبات التي نحتاج إليها في الرحلة حسب التقدير : $required_nb_buses = round(($travelers_nb / $nb_seats) * $taux)";
        $log_arr[] = "عدد المركبات التي نحتاج إلى إضافتها : $bus_nb = $required_nb_buses - $travelTemplateBusCount";
        $log_arr[] = "عدد المركبات سيتم إضافتها : $new_instance_nb نقريب إلى ($bus_nb / 2)";





        if ($bus_category_enum == 1) {
            if (!$busExampleObj) return array($this->translateMessage("Please define the vehicle example", $lang), "");

            list($err, $info, $warn, $tech, $newBusList) = $busExampleObj->genereRealBusListFromThisExample($lang, $params = array('new_instance_nb' => $new_instance_nb, 'return' => 'new', 'bus_code' => "", 'bus_color' => 0), $commit = true);
            foreach ($newBusList as $bus_order => $busItem) {
                $travelTemplateBusItem = TravelTemplateBus::loadByMainIndex($travel_template_id, $travelTemplateBusCount + $bus_order + 1, $busItem->id, $busItem->getVal("work_branch_id"), $create_obj_if_not_found = true);
            }
        }

        if ($bus_category_enum == 2) {
            // usine a gaz below, for the moment we will not support this category to review later
            /*
            // $pct_bus_spare keep or remove ?
        $pct_bus_spare = 0.0;  // 0 %
        $taux = (1 + $pct_bus_spare / 100.0);
        // taux des bus affectes a un group de bus prioritaire (groupe de bus ou une companie fournisseur)
        // $taux_prio into config
        $taux_prio = 70.0 / 100;

        $to_book_bus_nb = round($taux * $bus_nb);
        $log_arr[] = "نحتاج $to_book_bus_nb مركبة =~  (1+$pct_bus_spare/100.0) * $travelers_nb / $nb_seats ";
        // if we impose a specific example we keep it alone
        if ($busExampleObj) {
            $busList[$busExampleObj->id] = $busExampleObj;
        }
        // otherwise we look for all available bus real or examples with the same template 
        // and with the companies we deal with 
        else {

            $list_bus_company_mfk = $this->getVal("list_bus_company_mfk");
            $bus_template_id = $busTemplateObj->getId();
            $b = new Bus();
            if (!$list_bus_company_mfk) $list_bus_company_mfk = ",";
            $b->where("work_branch_id in (0 $list_bus_company_mfk 0) and bus_template_id=$bus_template_id and reel='Y'");
            //@todo : $bus_priority_order_by should be from company config
            $bus_priority_order_by = "example desc, bus_num asc";
            $busList = $b->loadMany($limit = $to_book_bus_nb, $bus_priority_order_by);
        }

        if (count($busList) == 0) {
            $mess = $this->translateMessage("can not genere buses, no bus available with this bus template", $lang) . " : [" .
                $busTemplateObj->getShortDisplay($lang) . "] " .
                $this->translateMessage("for companies who have convention with you (bus provider)");
            return array($mess, "");
        }


        $ttbObj = new TravelTemplateBus();
        $ttbObj->logicDelete($commit = true, $only_me = false, $where_clause = "travel_template_id = $tr_temp_id");

        $bus_order = 1;
        $found_all = 0;
        foreach ($busList as $busId => $busItem) {
            $this_bus_qty = round($to_book_bus_nb * $taux_prio);
            if ($this_bus_qty <= 2) $this_bus_qty = 2;
            $needed_nb = ($to_book_bus_nb >= $this_bus_qty) ? $this_bus_qty : $to_book_bus_nb;
            if ($needed_nb) {
                $travelTemplateBusItem = Travel TemplateBus::loadByMainIndex($tr_temp_id, $bus_order, $create_obj_if_not_found = true);
                list($found, $err, $log0) = $travelTemplateBusItem->assignAvailableBus($busItem, $needed_nb);
                if ($err) return array("genereBusList > $bus_order :      " . $err, "");
                if (!$found) {
                    $log_arr[] = $log0;
                    return array("genereBusList > $bus_order , no bus available for : $busItem     " . $err, "");
                    // soit on boucle sur les bus des compagnies qui nous autorisent a reserver 
                    // dans leurs bus selons des regles donnees
                    // soit on cherche dans tous les bus publiquement proposes
                    // @todo : implement this :
                    // list($found, $err,$log0) = $this->findAvailableBus(0);
                    // $log_arr[] = $log0;
                    // if($err) return array("genereBusList > $i :      ".$err,"");
                } else {
                    $log_arr[] = "تم العثور على$found مركبة : $busItem " . $log0;
                    $found_all += $found;
                    $to_book_bus_nb = $to_book_bus_nb - $found;
                    if ($to_book_bus_nb <= 0) break;
                    $bus_order++;
                }
            }
        } */
        }

        $log = implode("\n<br>", $log_arr);

        return array("", $log);
    }

    public function getBusJokerFromOstool($bus_num)
    {
        $travelTemplateBusObj = TravelTemplateBus::loadByMainIndex($this->id, $bus_num);
        if (!$travelTemplateBusObj) return [null, "No Joker bus num $bus_num for this travel template"];
        $busFound = $travelTemplateBusObj->het("bus_id");
        if (!$busFound) return [null, "Joker bus num $bus_num not defined in this travel template"];
        return [$busFound, ""];
    }

    // public estExpert()bus_reel_booked

    public function getBusCandidate($lang, $booking_start_date, $booking_start_time, $booking_end_date, $booking_end_time, $travel_id)
    {
        $err_arr = array();
        $log_arr = array();
        // recherche dans mes bus programmes
        // $tr_temp_id = $this->getId();
        $travelTemplateBusList = $this->get("travelTemplateBusList");
        // $travelTemplateBusCount = count($travelTemplateBusList);
        // $workBranch = $this->het("work_branch_id");

        $busCand = null;
        foreach ($travelTemplateBusList as $travelTemplateBusItem) {
            /**
             * @var Bus $bus
             */
            $bus = $travelTemplateBusItem->het("bus_id");
            $bus_num = $travelTemplateBusItem->getVal("bus_num");


            if ($bus) {
                //$log_arr[] = "تم اختيار المر كبة ". $bus;
                if (!$bus->sureIs("reel")) {

                    $log_arr[] = "حالة خطأ الباص رقم  " . $bus_num . "رغم كونها مجرد مثال ليست مركبة حقيقية تم إدرجها في برنامج الرحلة";
                } else {
                    list($isAvail, $reason) = $bus->isAvailableForPeriod($lang, $booking_start_date, $booking_start_time, $booking_end_date, $booking_end_time, $travel_id);
                    if (!$isAvail) {
                        $log_arr[] = "المركبة " . $bus . " غير متوفر لهذه الفترة [$booking_start_date $booking_start_time] إلى [$booking_end_date $booking_end_time ] " . $reason;
                    } else {
                        $busCand = $bus;
                    }
                }
            } else {
                $log_arr[] = "لا يوجد رقم تسلسلي للمركبة رقم $bus_num في برنامج الرحلة";
            }

            if ($busCand) {
                break;
            }
        }

        return array($busCand, implode("\n<br>", $log_arr), implode("\n<br>", $err_arr));
    }


    public function getFieldGroupInfos($fgroup)
    {
        if ($fgroup == "travel_props") return array("name" => $fgroup, "css" => "pct30");
        if ($fgroup == "options") return array("name" => $fgroup, "css" => "pct30");
        if ($fgroup == "travel_period") return array("name" => $fgroup, "css" => "pct30");


        return array("name" => $fgroup, "css" => "none");
    }

    public function getMyCLStep()
    {
        return "wizardv1_li";   // return "wizard1";
    }


    public function getWizardStepsClass()
    {
        return "steps_wizardv1 clearfix";   // return "hzmSteps";
    }

    public function getStepLiContentHtml($step_num, $step_name)
    {
        return "<span class=\"number\">${step_num}.</span> ${step_name}";
    }

    public function getWizardClass()
    {
        return "wizardv1";
    }

    public function getArrivalAndLeaveDayTimesForCity($city_num)
    {
        // the trip that arrive to this city
        $trip_arrival = $city_num;

        //  the trip that leave from this city
        $trip_leave = $city_num + 1;

        $travelTemplateTripList = $this->get("travelTemplateTripList");
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            if ($travelTemplateTripItem->getVal("trip_num") == $trip_leave) {
                $leave_day  = $travelTemplateTripItem->getVal("departure_day");;
                $leave_time = $travelTemplateTripItem->getVal("departure_time");
            }

            if ($travelTemplateTripItem->getVal("trip_num") == $trip_arrival) {
                $arrival_day  = $travelTemplateTripItem->getVal("arrival_day");;
                $arrival_time = $travelTemplateTripItem->getVal("arrival_time");
            }
        }



        return array($arrival_day, $arrival_time, $leave_day, $leave_time);
    }

    public function calcList_bus_company_mfk()
    {
        $arrList_bus_company = array();
        $arrList_bus_company[] = $this->getVal("work_branch_id");
        $branchObj = $this->hetBranch();
        if ($branchObj) $arrList_bus_company[] = $branchObj->getId();

        //@todo : also from bus conventions

        return "," . implode(",", $arrList_bus_company) . ",";
    }

    public function calcTrips_program($travelObj = null)
    {
        $default_arrival_location = "";
        if (!$default_arrival_location) {
            if (!$this->containResidence()) $default_arrival_location = "محطة المركبة";
            else $default_arrival_location = "الفندق";
        }

        $default_depart_location = "";
        if (!$default_depart_location) {
            if (!$this->containResidence()) $default_depart_location = "محطة المركبة";
            else $default_depart_location = "الفندق";
        }

        $res = "";
        $res .= "<div id='panel'><div class='segments'>";
        $travelTemplateTripList = $this->get("travelTemplateTripList");
        $trips_nb = $this->trips_nb;
        $depart_city_id = $this->getVal("depart_city_id");
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            $tripId = $travelTemplateTripItem->getId();
            $trip_num = $travelTemplateTripItem->trip_num;
            if ($trip_num == 1) $depart_location = $this->start_place;
            else $depart_location = $default_depart_location;

            if ($trip_num == 1) $depart_location = $this->start_place;
            else $depart_location = $default_depart_location;

            if ($trips_nb == $trip_num) $arrival_location = $this->arrival_place;
            else $arrival_location = $default_arrival_location;

            $dep_city = $travelTemplateTripItem->showAttribute("departure_city_id");
            $dep_day  = $travelTemplateTripItem->decode("departure_day");;
            $dep_day  = trim($dep_day);
            $dep_day  = trim($dep_day, "]");
            $dep_day  = trim($dep_day, "[");
            list($dep_day_a, $dep_day_b) = explode("[", $dep_day);

            $dep_time = $travelTemplateTripItem->showAttribute("departure_time");
            if (($trip_num == 1) and ($travelObj)) // then consider the departure time of the trvael not the template
            {
                $dep_time = $travelObj->getVal("planned_start_time");
            }


            $arr_city_id = $travelTemplateTripItem->getVal("arrival_city_id");
            $arr_city = $travelTemplateTripItem->showAttribute("arrival_city_id");
            $arr_day  = $travelTemplateTripItem->decode("arrival_day");;
            $arr_day  = trim($arr_day);
            $arr_day  = trim($arr_day, "]");
            $arr_day  = trim($arr_day, "[");
            list($arr_day_a, $arr_day_b) = explode("[", $arr_day);

            $arr_time = $travelTemplateTripItem->showAttribute("arrival_time");

            $duration = $travelTemplateTripItem->calcTrip_duration();
            $distance_val = $travelTemplateTripItem->distance;
            if ($distance_val < 300) $distance_categ = "easy";
            elseif ($distance_val < 550) $distance_categ = "medium";
            else $distance_categ = "sabr";

            $distance_show = $travelTemplateTripItem->showAttribute("distance");

            list($duration_h, $duration_m, $duration_s) = explode(":", $duration);
            $duration_show = "$duration_h س ";
            if ($duration_m > 0) $duration_show .= "و $duration_m دق";

            $bus_template_name = $this->showAttribute("bus_template_id");
            $travel_level_name = $this->showAttribute("travel_level");
            $travel_level = $this->getVal("travel_level");

            if ($arr_city_id == Travel::$CITY_MAKKA) {
                $wishes_sentence = "عمرة مقبولة إن شاء الله";
                $wishes_css = "wishes_omra";
            } elseif ($arr_city_id == Travel::$CITY_MADINA) {
                $wishes_sentence = "زيارة مقبولة إن شاء الله";
                $wishes_css = "wishes_ziara";
            } elseif ($arr_city_id == $depart_city_id) {
                $wishes_sentence = "الحمد لله على السلامة";
                $wishes_css = "wishes_return";
            } else {
                $wishes_sentence = "إقامة طيبة وسعيدة إن شاء الله";
                $wishes_css = "wishes_siaha";
            }

            $res .= "<div class='segment'>
                                       <div class='depart'>
                                                <div class='traveldatetime'>
                                                        <span class='date'>$dep_day_b
                                                        </span><span class='hzm_time'> $dep_time</span>  
                                                </div>
                                                <div class='travel_info bus_station'><strong>$dep_city</strong> $depart_location
                                                </div>
                                        </div>
                                        <div class='mid'>
                                                <div class='bar_datetime'>
                                                        <div class='mid-bus travel-icon-bus'>
                                                        </div>
                                                </div>
                                                <div class='travel_info'>
                                                        <strong class='duration'>$duration_show</strong>
                                                        <div class='bus-brand-logo'>
                                                        </div>
                                                        <span class='bus_type'>$bus_template_name</span>
                                                        <div class='meta'> 
                                                                <!-- t_t_trip_id $tripId -->
                                                                <span class='bus-class-name bus-travel-categ-$travel_level'>$travel_level_name </span>
                                                                <br>
                                                                <div class='distance-class distance-class-categ-$distance_categ'>$distance_show </div>
                                                        </div>
                                                </div>
                                        </div>
                                        <div class='arrive'>
                                                <div class='traveldatetime'>
                                                        <span class='date'>$arr_day_b
                                                        </span><span class='hzm_time'> $arr_time</span> 
                                                </div>
                                                <div class='travel_info bus_station'><strong>$arr_city</strong> $arrival_location  
                                                </div>
                                        </div>
                                        <div class='layover'>
                                                <div class='over_datetime'>
                                                </div>
                                                <div class='travel_info'>
                                                        <div class='wishes $wishes_css'>$wishes_sentence</div>
                                                </div>
                                        </div>
                                </div>";
        }
        $res .= "</div></div>";

        return $res;
    }

    public function calcTrips_list($ul = true, $li = true, $details = false)
    {
        $res = "";
        if ($ul)  $res .= "<ul class='btb_trips'>";
        $travelTemplateTripList = $this->get("travelTemplateTripList");
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            if ($li) $res .= "<li>";
            else $res .= "المغادرة من ";

            $res .= "<div class='hzm_trip'>";
            $res .= "<span class='hzm_city'>" . $travelTemplateTripItem->showAttribute("departure_city_id") . "</span>";
            $res .= " ";
            $res .= $travelTemplateTripItem->decode("departure_day");
            $res .= "</div>";
            if ($details) $res .= "<div class='hzm_trip_separator'>";
            if ($details) $res .= " المغادرة الساعة ";
            if ($details) $res .= "</div>";
            $res .= "<div class='hzm_trip_separator'>";
            $res .= "<span class='hzm_time'>" . $travelTemplateTripItem->showAttribute("departure_time") . "</span>";
            $res .= "</div>";
            if ($li) $res .= "</li>";
            else $res .= " ";

            if ($li) $res .= "<li>";
            else $res .= "الوصول بمشيئة الله إلى";

            $res .= "<div class='hzm_trip'>";
            $res .= "<span class='hzm_city'>" . $travelTemplateTripItem->showAttribute("arrival_city_id") . "</span>";
            $res .= " ";
            $res .= $travelTemplateTripItem->decode("arrival_day");
            $res .= "</div>";
            if ($details) $res .= "<div class='hzm_trip_separator'>";
            if ($details) $res .= " الوصول الساعة ";
            if ($details) $res .= "</div>";
            $res .= "<div class='hzm_trip_separator'>";
            $res .= "<span class='hzm_time'>" . $travelTemplateTripItem->showAttribute("arrival_time") . "</span>";
            $res .= "</div>";
            if ($li) $res .= "</li>";
            else $res .= " ";
        }
        if ($ul)  $res .= "</ul>";
        return $res;
    }

    public function calcTravel_duration($what = "value")
    {
        $departure_frist_day = 0;
        // $departure_time = "";

        $arrival_last_day = 0;
        // $arrival_time = "";
        // $hist = "";
        $durn = 0.0;
        $travelTemplateTripList = $this->get("travelTemplateTripList");
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            if (!$departure_frist_day) $departure_frist_day = intval($travelTemplateTripItem->getVal("departure_day"));
            // if (!$departure_time) $departure_time = $travelTemplateTripItem->getVal("departure_time");

            $arrival_last_day = intval($travelTemplateTripItem->getVal("arrival_day"));
            // $arrival_time = $travelTemplateTripItem->getVal("arrival_time");
            //$hist .= "[$departure_day/$departure_time/$arrival_day/$arrival_time] ";


        }

        $durn += floatval($arrival_last_day - $departure_frist_day);

        //if($durn<=0.0) throw new AfwRuntimeException($this->getId()." : his = $hist, durn=floatval($arrival_day - $departure_day)=$durn");
        return $durn; // @todo : take in consideration times ?
    }


    public function getTravelListCount()
    {
        if ($this->travelListCount < 0) $this->travelListCount = $this->getRelation("travelList")->count();
        return $this->travelListCount;
    }

    public function copyMeToOtherCompany(int $work_branch_id)
    {
        $except_fields = array("work_branch_id" => true, "travel_template_name" => true,);
        if (!$this->getVal("travel_template_name")) return array("TravelTemplate::copyMeToOtherCompany : no travel_template_name", "");
        if (!$work_branch_id) return array("TravelTemplate::copyMeToOtherCompany : no work_branch_id", "");
        $ttNew = TravelTemplate::loadByMainIndex($work_branch_id, $this->getVal("travel_template_name"), $create_obj_if_not_found = true);
        if (count($ttNew->get("travelList")) > 0) return array("this template is already working and generating travels, can't erase it", "", null);
        $ttNew->copyDataFrom($this, $except_fields, $except_if_filled_fields = null);
        $ttNew->commit();

        $travelTemplateTripList = $this->get("travelTemplateTripList");
        $except_fields_2 = array("travel_template_id" => true, "trip_num" => true,);
        foreach ($travelTemplateTripList as $travelTemplateTripItem) {
            $tttObj = TravelTemplateTrip::loadByMainIndex($ttNew->getId(), $travelTemplateTripItem->getVal("trip_num"), $create_obj_if_not_found = true);
            $tttObj->copyDataFrom($travelTemplateTripItem, $except_fields_2, $except_if_filled_fields = null);
            $tttObj->commit();
        }
        $ttNew->updateMyTravelPeriod();

        return array("", "done", $ttNew);
    }

    public function calcTravel_program_id($what = 'value')
    {
        list($x, $y, $travelProgramObj,) = $this->genereMyTravelProgram();

        return AfwLoadHelper::giveWhat($travelProgramObj, $what);
    }

    public function genereMyTravelProgram()
    {
        if ($this->generated_bus_program) return $this->generated_bus_program;
        // $file_dir_name = dirname(__FILE__);
        // require_once("$file_dir_name/../btb/travel_program.php");
        $depart_city_id = $this->getVal("depart_city_id");
        $city1_id = $this->getVal("city1_id");
        $city2_id = $this->getVal("city2_id");
        $city3_id = $this->getVal("city3_id");
        $trips_nb = $this->getVal("trips_nb");
        $distance_c1 = intval($this->getVal("distance_c1"));
        $distance_c2 = intval($this->getVal("distance_c2"));
        $distance_c3 = intval($this->getVal("distance_c3"));
        $distance_return = intval($this->getVal("distance_return"));

        $full_distance = $distance_c1;
        if ($trips_nb == 2) $full_distance += $distance_c1;
        if ($trips_nb == 3) $full_distance += ($distance_c2 + $distance_return);
        if ($trips_nb == 4) $full_distance += ($distance_c2 + $distance_c3 + $distance_return);
        $full_residence = $this->getVal("full_residence");
        $travelProgramObj = TravelProgram::loadByMainIndex($trips_nb, $full_residence, $depart_city_id, $city1_id, $city2_id, $city3_id, $create_obj_if_not_found = true);
        $travelProgramObj->set("full_distance", $full_distance);
        $travelProgramObj->commit();
        $travel_duration = $this->updateMyTravelPeriod();

        $this->generated_bus_program = array("", "", $travelProgramObj, $travel_duration);

        return $this->generated_bus_program;
    }



    protected function getSpecificDataErrors(
        $lang = 'ar',
        $show_val = true,
        $step = 'all',
        $erroned_attribute = null,
        $stop_on_first_error = false,
        $start_step = null,
        $end_step = null
    ) {
        $hijri_current_date = AfwDateHelper::currentHijriDate();

        $sp_errors = array();

        if ($this->stepContainAttribute($step, "first_travel_date") and ($this->getVal("first_travel_date") < $hijri_current_date)) {
            $sp_errors["first_travel_date"] = "تاريخ الرحلة القادمة يجب أن يكون في المستقبل";
        }

        return $sp_errors;
    }

    public function getGeneralEvaluation()
    {
        //@todo to be implemeneted
        return 50.0;
    }

    public function updateMyTravelPeriod()
    {
        $travel_duration = $this->calcTravel_duration();
        $this->set("travel_period", $travel_duration);
        $this->commit();

        return $travel_duration;
    }

    public static function updateTravelPeriodIfNeeded()
    {
        $ttObj = new TravelTemplate();
        $ttObj->where("travel_period is null or travel_period = 0");
        $ttObjList = $ttObj->loadMany();
        foreach ($ttObjList as $ttObjItem) $ttObjItem->updateMyTravelPeriod();
    }


    public static function findAvailablePrograms($programInfo, $period_margin = 0, $work_branch_id = 0, $travel_time = "any")
    {

        $departure_city_id  = $programInfo["departure_city"];
        if (!$departure_city_id) AfwRunHelper::safeDie("departure city is mandatory. programInfo=" . var_export($programInfo, true));
        $arrival_city1_id   = $programInfo["arrival_city1"];
        if (!$arrival_city1_id) AfwRunHelper::safeDie("arrival city1 is mandatory. programInfo=" . var_export($programInfo, true));
        $arrival_city2_id   = $programInfo["arrival_city2"];
        $arrival_city3_id   = $programInfo["arrival_city3"];
        $period             = $programInfo["period"];
        if (!$period) AfwRunHelper::safeDie("period is mandatory. programInfo=" . var_export($programInfo, true));
        $need_sakan         = $programInfo["need_sakan"];
        $level_min          = $programInfo["level_min"];
        if (!$level_min) AfwRunHelper::safeDie("level_min is mandatory. programInfo=" . var_export($programInfo, true));
        $travel_type        = $programInfo["travel_type"];

        $ttObj = new TravelTemplate();

        $departureCityObj = City::loadById($departure_city_id);

        $k150_city_mfk = trim($departureCityObj->getVal("k150_city_mfk"), ",");
        if (!$k150_city_mfk) $k150_city_mfk = "0";

        $k150_city_list = "$departure_city_id," . $k150_city_mfk;

        TravelTemplate::updateTravelPeriodIfNeeded();


        $ttObj->where("depart_city_id in ($k150_city_list)");
        $ttObj->select("city1_id", $arrival_city1_id);
        if (!$arrival_city2_id) $arrival_city2_id = 0;
        $ttObj->select("city2_id", $arrival_city2_id);
        if (!$arrival_city3_id)  $arrival_city3_id = 0;
        $ttObj->select("city3_id", $arrival_city3_id);

        $ttObj->where("travel_level >= $level_min");
        $period_min = $period - $period_margin;
        $period_max = $period + $period_margin;
        $ttObj->where("travel_period between $period_min and $period_max");

        if ($work_branch_id) {
            $wbObj = WorkBranch::loadById($work_branch_id);
            $list_of_branch_ids = $wbObj->getMyBranchsId();
            $ttObj->where("work_branch_id in ($list_of_branch_ids)");
        }

        //@todo time limits should be in settings ?
        if ($travel_time == "morning") $ttObj->where("travel_time between '05:01' and '12:00'");
        if ($travel_time == "evening") $ttObj->where("travel_time between '12:01' and '19:30'");
        if ($travel_time == "night") $ttObj->where("(travel_time between '19:31' and '23:59' or travel_time between '00:00' and '05:00')");

        //@todo check is omra means there's miqat in list of stop stations
        // if($travel_type=="omra") ...
        if ($need_sakan) {
            $ttObj->select("full_residence", "Y");
        }
        $toteval = 0;

        $ttObjList = $ttObj->loadMany();
        foreach ($ttObjList as $id => $ttObjItem) {
            $ttObjList[$id]->debugg_geneval = $ttObjItem->getGeneralEvaluation();
            $toteval += $ttObjList[$id]->debugg_geneval;
        }

        return array($toteval, $ttObjList);
    }

    public function getAvailableDepartureGDates($travelTimingInfo)
    {
        $departure_gdate_from = $travelTimingInfo["gfrom"];
        $departure_gdate_to   = $travelTimingInfo["gto"];

        $departureGDateList = $this->relTravelList()->resetWhere("travel_gdate >= '$departure_gdate_from' 
                                                                        and travel_gdate <= '$departure_gdate_to' 
                                                                        and travel_status_id = 30")->orderBy("travel_gdate asc")->getArray("travel_gdate", $distinct = true);

        return $departureGDateList;
    }

    public function getTravelList(int $status_id, string $start_date, string $end_date, int $my_limit)
    {
        // VH for branch
        $branchIsCond = WorkBranch::getCurrentBranchIdsCond();

        $travelList = $this->relTravelList()->resetWhere("$branchIsCond and travel_gdate >= '$start_date' 
                                                                        and travel_gdate <= '$end_date' 
                                                                        and travel_status_id in ($status_id)")->orderBy("travel_gdate asc")->limit($my_limit)->getList($sql_only = false);

        //if($this->id==1) throw new AfwRuntimeException(var_export($travelList,true)); you can debugg better with param $sql_only=true in previous call
        $min_travel_date = "1777-12-27";
        $min_return_date = "1777-12-29";
        foreach ($travelList as $travelItem) {
            $tmp_min_travel_date = $travelItem->getVal("travel_date");
            $tmp_min_return_date = $travelItem->getVal("return_date");
            if ($tmp_min_travel_date < $min_travel_date) {
                $min_travel_date = $tmp_min_travel_date;
                $min_return_date = $tmp_min_return_date;
            }
        }

        return array($travelList, $min_travel_date, $min_return_date);
    }

    public static function genereAllNextTravels($max_days = 10)
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $obj = new TravelTemplate();
        $obj->select("active", "Y");
        $objList = $obj->loadMany();
        $errors_arr = array();
        $infos_arr = array();
        foreach ($objList as $objItem) {
            list($err, $inf) = $objItem->genereNextTravels($lang, $max_days); // 10 to avoid heavy process in admin interface
            if ($err) $errors_arr[] = $err;
            if ($inf) $infos_arr[] = $inf;
        }

        return array($objList, $errors_arr, $infos_arr);
    }

    public function bootstrapTravelsToNewStatus($lang = "ar")
    {
        // list($err1, $inf1) = $this->genere BusProgramsAndPricings($lang);
        list($err_arr, $inf_arr) = TravelService::moveTravelsToNewStatus($this, null, $managed_status = array(10 => true, 20 => true, 30 => true, 40 => true, 50 => true, 60 => true, 70 => true, 80 => true,));
        // if($err1) $err_arr[] = $err1;
        // if($inf1) $inf_arr[] = $inf1;
        return AfwFormatHelper::pbm_result($err_arr, $inf_arr, $sep = "<br>\n");
    }
    /*
        public function genere BusProgramsAndPricings($lang="ar")
        {
                // $return_program_list=false;
                // $busUnique=null, $travelCompanyUnique=null, $travelTemplateUnique=null;
                $travelTemplateBusList = $this->get("travelTemplateBusList");
                $errors_arr = array();
                $infos_arr = array();
                $infos_arr[] = "عدد المركبات التي سيتم  العمل عليها : " . count($travelTemplateBusList);
                foreach($travelTemplateBusList as $ttbusObj)
                {
                        $ttbusObjDisp = $ttbusObj->getShortDisplay($lang);
                        $busUnique = $ttbusObj->het("bus_id");
                        if($busUnique) 
                        {
                                $busUniqueOwner = $busUnique->hetOwner();
                                $busUniqueDisp = $busUnique->getShortDisplay($lang);

                        }        
                        else
                        {
                                $busUniqueOwner = null;
                                $busUniqueDisp = "";
                        } 
                        $woObj = $this->het("work_branch_id");
                        if($busUnique and $busUniqueOwner and $woObj) 
                        {
                                
                                list($err, $inf) = $busUniqueOwner->genere BusProgramsAndPricings($lang, $return_program_list=false, $busUnique, $woObj, $this);  
                                if($err) $errors_arr[] = $err;
                                $infos_arr[] = $busUniqueDisp." : ".$inf;
                        }
                        else
                        {
                                if(!$busUniqueDisp)  $errors_arr[] = "for this travel template bus $ttbusObjDisp, the bus is not defined";
                                if(!$busUniqueOwner) $errors_arr[] = "for this travel template bus $ttbusObjDisp, the owner of bus $busUniqueDisp is not defined : "." bus unique = ".var_export($busUnique,true);
                                if(!$woObj)         $errors_arr[] = "for this travel template bus $ttbusObjDisp, the travel comapny is not defined";
                        }        
                }

                return AfwFormatHelper::pbm_result($errors_arr,$infos_arr);
        }*/

    public function getPublicSeatsPrices($week_period_enum, $period_type_enum, $yperiod_id)
    {
        $seatPriceList = $this->relSeatPricingList()->resetWhere("week_period_enum=$week_period_enum and period_type_enum=$period_type_enum and yperiod_id = $yperiod_id")->getList();
        $seat_price_arr = array();
        // @todo from settings, to avoid errors
        $price_min = 15.00;
        $price_max = 1000.00;
        foreach ($seatPriceList as $seatPriceItem) {
            if (($seatPriceItem->getVal("price") >= $price_min) and ($seatPriceItem->getVal("price") <= $price_max)) {
                $seat_price_arr[$seatPriceItem->getVal("seat_category_enum")]  = $seatPriceItem->getVal("price");
            }
        }

        return $seat_price_arr;
    }

    public function getDiscountForNbNights($nb_nights)
    {
        // @todo in settings we should define discount if more than one night
        // for the moment no discount 0%
        return 0.0;
    }

    public function getPublicSakanPrices($week_period_enum, $period_type_enum, $yperiod_id, $nb_nights)
    {
        $sakanPriceList = $this->relSakanPricingList()->resetWhere("week_period_enum=$week_period_enum and period_type_enum=$period_type_enum and yperiod_id = $yperiod_id")->getList();
        $sakan_price_arr = array();
        // @todo from settings, to ignore eventual bad entered prices
        $price_min = 15.00;
        $price_max = 3000.00;
        foreach ($sakanPriceList as $sakanPriceItem) {
            if (($sakanPriceItem->getVal("price") >= $price_min) and ($sakanPriceItem->getVal("price") <= $price_max)) {
                $sakan_price_arr[$sakanPriceItem->getVal("roombed_enum")]  = round($sakanPriceItem->getVal("price") * $nb_nights * (100.0 - $this->getDiscountForNbNights($nb_nights))) / 100.0;
            }
        }
        // throw new AfwRuntimeException("<pre class='php'>sakanPriceList=" . var_export($sakanPriceList, true) . "\n sakan_price_arr=" . var_export($sakan_price_arr, true) . "</pre>");
        return $sakan_price_arr;
    }

    public function getNextTravels()
    {
        return $this->getTravelList("10,20,30,40", date("Y-m-d"), "2111-01-30", 9999);
    }

    public function publishSeatPricing($lang = "ar")
    {
        $errors_arr = [];
        $infos_arr = [];
        list($travelList, $min_travel_date, $min_return_date) = $this->getNextTravels();

        foreach ($travelList as $travelItem) {
            list($err, $info) = $travelItem->updateTravelSeatsAndPrices($lang);
            if ($err) $errors_arr[] = $err;
            if ($info) $infos_arr[] = $info;
        }
        //throw new AfwRuntimeException("xxxx res =".var_export(AfwFormatHelper::pbm_result($errors_arr,$infos_arr)));
        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    public function isDraft()
    {
        return true;
    }

    public function shouldBeCalculatedField($attribute)
    {
        if ($attribute == "tparent_id") return true;
        if ($attribute == "city_mfk") return true;
        if ($attribute == "last_city_id") return true;
        if ($attribute == "dow") return true;
        if ($attribute == "travel_duration") return true;
        if ($attribute == "trips_program") return true;
        return false;
    }

    public function hetRoad1()
    {
        return null;
    }

    public function hetRoad2()
    {
        return null;
    }

    public function hetRoad3()
    {
        return null;
    }

    public function hetRoadr()
    {
        return null;
    }


    public function calcSeatTypesTable()
    {
        $htmlTable = "<table class=\"grid\"><thead><tr><th>صنف المقعد</th><th>الشكل</th><th>العدد</th></tr></thead>
        <tbody>";

        $travelerTypeList = $this->get("traveler_type_mfk");
        foreach ($travelerTypeList as $travelerTypeItem) {
            $travelerTypeDesc = $travelerTypeItem->getDisplay("ar");
            $seatTypeCode = $travelerTypeItem->getSeatTypeCode();
            $htmlTable .= "<tr>
                            <td>$travelerTypeDesc</td>
                            <td>
                                <span   id=\"seat_chakl_$seatTypeCode\" 
                                        class=\"hzm_available_seat bus_seat bus seat_$seatTypeCode ready seat_rotate_rotate\" 
                                        style=\"width: 22px;height: 22px;
                                                line-height: 22px;
                                                margin: 0 !important;
                                                margin-top: -10px !important;\">
                                </span>
                            </td>
                            <td id='nb_seats_$seatTypeCode'>0</td>
                            </tr>";
        }


        $htmlTable .= "
        </tbody>
        </table>";
        return $htmlTable;
    }

    /**
     * @return array
     */

    public function getDistribSeats()
    {
        $distribObj = $this->het("traveler_distribution_id");
        $exampleBusObj = $this->het("example_bus_id");

        if ($distribObj and $exampleBusObj) {
            $max_rows = $exampleBusObj->getMaxRows();
            $total_rows_end = 0;

            // front
            $front_traveler_type_id =  $distribObj->getVal("front_traveler_type_id");
            $front_rows_pct  =  $distribObj->getVal("front_rows_pct");
            $front_rows_nb = round($max_rows * $front_rows_pct / 100);
            $front_rows_start = $total_rows_end + 1;
            $total_rows_end = $front_rows_end = $front_rows_nb + $front_rows_start - 1;

            // middle
            $middle_traveler_type_id =  $distribObj->getVal("middle_traveler_type_id");
            $middle_rows_pct  =  $distribObj->getVal("middle_rows_pct");
            $middle_rows_nb = round($max_rows * $middle_rows_pct / 100);
            $middle_rows_start = $total_rows_end + 1;
            $total_rows_end = $middle_rows_end = $middle_rows_nb + $middle_rows_start - 1;

            // back
            $back_traveler_type_id =  $distribObj->getVal("back_traveler_type_id");
            $back_rows_pct  =  $distribObj->getVal("back_rows_pct");
            $back_rows_nb = round($max_rows * $back_rows_pct / 100);
            $back_rows_start = $total_rows_end + 1;
            $total_rows_end = $back_rows_end = $max_rows;

            return [
                'front' => ['traveler_type_id' => $front_traveler_type_id, 'start' => $front_rows_start, 'end' => $front_rows_end,],
                'middle' => ['traveler_type_id' => $middle_traveler_type_id, 'start' => $middle_rows_start, 'end' => $middle_rows_end,],
                'back' => ['traveler_type_id' => $back_traveler_type_id, 'start' => $back_rows_start, 'end' => $back_rows_end,],
            ];
        }

        return array();
    }


    /**
     * @return string
     */

    public function seatCodeList(int $start, int $end)
    {
        $all_seats_arr = [];
        /**
         * @var BusTemplate
         */
        $busTemplateObj = $this->het("bus_template_id");
        list($all_cols,) = $busTemplateObj->getCols();
        foreach ($all_cols as $col) {
            for ($k = $start; $k <= $end; $k++) {
                $all_seats_arr[] = $col . $k;
            }
        }

        return "'" . implode("','", $all_seats_arr) . "'";
    }


    public function forceUpdateSeatsTravelTypes($lang = 'ar')
    {
        $nb = $this->updateSeatTravelType($doForTravelBusId = 0, $forceAll = true);
        return ["", "$nb seats updated"];
    }


    public function updateSeatTravelType($doForTravelBusId = 0, $forceAll = false)
    {
        $nb = 0;
        $distribSeatsArr = $this->getDistribSeats();
        foreach ($distribSeatsArr as $distyp => $distribSeatsRow) {
            $start = $distribSeatsRow['start'];
            $end = $distribSeatsRow['end'];
            $list_seat_codes = $this->seatCodeList($start, $end);
            $traveler_type_id = $distribSeatsRow['traveler_type_id'];

            $tsObj = new TravelSeat();
            $tsObj->select("travel_template_id", $this->id);
            if (!$forceAll) $tsObj->where("traveler_type_id = 0 or traveler_type_id is null");
            if ($doForTravelBusId) $tsObj->select("travel_bus_id", $doForTravelBusId);
            $tsObj->where("booking_id is null or booking_id=0");
            $tsObj->where("seat_code in ($list_seat_codes)");
            $tsObj->set("traveler_type_id", $traveler_type_id);
            $nb += $tsObj->update(false);
        }

        return $nb;
    }
}
