<?php
// http://localhost/pag/main.php?Main_Page=afw_pag_me.php&cl=BusPricing&currmod=btb&uie=1

$file_dir_name = dirname(__FILE__);

// old include of afw.php
// old call to AutoLoader::addMainModule('btb');

class WorkBranch extends BtbObject
{

    public static $MY_ATABLE_ID = 13758;


    public static $DATABASE        = "";
    public static $MODULE            = "btb";
    public static $TABLE            = "";
    public static $DB_STRUCTURE = null;

    private static $myPeriodList = [];

    public static $fromOrgunitIdToWorkbranchId = [];

    public function __construct()
    {
        parent::__construct("work_branch", "id", "btb");
        BtbWorkBranchAfwStructure::initInstance($this);
    }

    public static function loadById($id)
    {
        $obj = new WorkBranch();
        if ($id != 1) $obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }

    public function select_visibilite_horizontale($dropdown = false)
    {

        // VH for branch
        $branchIsCond = WorkBranch::getCurrentBranchIdsCond("me.id");
        $this->where($branchIsCond);
        $selects = [];
        $this->select_visibilite_horizontale_default($dropdown, $selects);
    }



    public static function loadAllFromHrm()
    {
        $nb_i = 0;
        $nb_u = 0;
        $objOrg = new Orgunit();
        $objOrg->where("id_domain = 15 and active='Y'");
        $objOrgList = $objOrg->loadMany();

        foreach ($objOrgList as $objOrgItem) {
            $wbObj = self::fromOrgunitToWorkbranch($objOrgItem);
            if ($wbObj->is_new) $nb_i++;
            elseif ($wbObj->is_updated) $nb_u++;
        }

        return [$nb_i, $nb_u];
    }

    /**
     * @param int $org_unit_id
     */
    public static function fromOrgunitIdToWorkbranchId($org_unit_id)
    {
        if (!$org_unit_id) return 0;
        if (!self::$fromOrgunitIdToWorkbranchId[$org_unit_id]) {
            $objOrgItem = Orgunit::loadById($org_unit_id);
            $parent_id = $objOrgItem->getVal("id_sh_parent");
            $parentOrg = $objOrgItem->het("id_sh_parent");
            if (!$parent_id or !$parentOrg) $wb_parent_id = 0;
            else {
                $parentWB = self::fromOrgunitToWorkbranch($parentOrg);
                $wb_parent_id = $parentWB->id;
            }
            $crm_code = $objOrgItem->getVal("crm_code");
            $objWorkbranch = WorkBranch::loadByMainIndex($wb_parent_id, $crm_code);
            $objWorkbranchId = $objWorkbranch ? $objWorkbranch->id : 0;
            if (!$objWorkbranchId) $objWorkbranchId = "not-found";

            self::$fromOrgunitIdToWorkbranchId[$org_unit_id] = $objWorkbranchId;
        }

        if (self::$fromOrgunitIdToWorkbranchId[$org_unit_id] == "not-found") return 0;

        return self::$fromOrgunitIdToWorkbranchId[$org_unit_id];
    }

    /**
     * @param Orgunit $objOrgItem
     */
    public static function fromOrgunitToWorkbranch($objOrgItem)
    {
        $parent_id = $objOrgItem->getVal("id_sh_parent");
        $parentOrg = $objOrgItem->het("id_sh_parent");
        if (!$parent_id or !$parentOrg) $wb_parent_id = 0;
        else {
            $parentWB = self::fromOrgunitToWorkbranch($parentOrg);
            $wb_parent_id = $parentWB->id;
        }
        $crm_code = $objOrgItem->getVal("crm_code");
        return WorkBranch::loadByMainIndex($wb_parent_id, $crm_code, true, $objOrgItem->getVal("titre_short"), $objOrgItem->getVal("titre_short_en"));
    }

    public function updateMeFromOrgunit($lang = "ar")
    {
        $crm_code = $this->getVal("company_code");
        $objOrgItem = Orgunit::loadByCRMCode($crm_code);
        if (!$objOrgItem) return ["Orgunit not found", ""];
        $wbObj = WorkBranch::fromOrgunitToWorkbranch($objOrgItem);
        if ($wbObj->is_new) $message = "Company inserted";
        elseif ($wbObj->is_updated) $message = "Company updated";
        else $message = "Nothing done";
        $this->reloadMe();

        return ["", $message];
    }


    public function createUpdateMyOrgunit($commit = true)
    {


        $parentWB = $this->het("parent_id");
        $parentOrgunit = null;
        $parent_id = 0;
        // avoid infinite loop
        if ($parentWB and ($parentWB->id != $this->id)) {
            $parentOrgunit = $parentWB->createUpdateMyOrgunit();
        }

        if ($parentOrgunit) $parent_id = $parentOrgunit->id;

        $crm_code = $this->getVal("company_code");

        $orgunitObj = Orgunit::loadByCRMCode($crm_code, $create_obj_if_not_found = true);
        if (!$orgunitObj) return null;
        if ($orgunitObj->is_new) {
            if ($parent_id) $id_sh_type = 8;
            else $id_sh_type = 6;
            $orgunitObj->set("id_sh_parent", $parent_id);
            $orgunitObj->set("id_sh_type", $id_sh_type);
        }
        $orgunitObj->set("titre_short_en", $this->getVal("name_en"));
        $orgunitObj->set("titre_short", $this->getVal("name_ar"));
        $orgunitObj->set("titre_en", $this->getVal("name_en"));
        $orgunitObj->set("titre", $this->getVal("name_ar"));
        $orgunitObj->set("id_domain", 15);
        $orgunitObj->commit();


        if ($this->getVal("org" . "unit_id") != $orgunitObj->getId()) {
            $this->set("org" . "unit_id", $orgunitObj->getId());
        }

        if ($commit) $this->commit();

        return $orgunitObj;
    }

    /**
     * @param int $parent_id, 
     * @param string $company_code
     */

    public static function loadByMainIndex($parent_id, $company_code, $create_obj_if_not_found = false, $name_ar = "", $name_en = "")
    {


        $obj = new WorkBranch();
        $obj->select("company_code", $company_code);
        $obj->select("parent_id", $parent_id);

        if ($obj->load()) {
            if ($create_obj_if_not_found) {
                if ($name_ar) $obj->set("name_ar", $name_ar);
                if ($name_en) $obj->set("name_en", $name_en);
                /* throw new AfwRuntimeException("obj updating : ".var_export($obj, true));*/
                if ($obj->activate()) $obj->is_updated = true;
            }
            // else throw new AfwRuntimeException("obj will not be updated");
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("company_code", $company_code);
            $obj->set("parent_id", $parent_id);
            if ($name_ar) $obj->set("name_ar", $name_ar);
            if ($name_en) $obj->set("name_en", $name_en);

            $obj->insertNew();
            if (!$obj->id) return null; // means beforeInsert rejected insert operation
            $obj->is_new = true;
            return $obj;
        } else return null;
    }

    /**
     * @param int $org_unit_id
     */
    public static function OrunitIdToMyId($org_unit_id)
    {
        $wbObj = self::loadByOrgunitId($org_unit_id);
        return $wbObj->id;
    }

    /**
     * @param int $org_unit_id
     */
    public static function loadByOrgunitId($org_unit_id)
    {
        if (!$org_unit_id) throw new AfwRuntimeException("loadByMainIndex : org_unit_id is mandatory field");


        $obj = new WorkBranch();
        $obj->select("org" . "unit_id", $org_unit_id);

        if ($obj->load()) {
            return $obj;
        } else return null;
    }



    public function getDisplay($lang = "ar")
    {
        $data = array();
        $link = array();


        list($data[0], $link[0]) = $this->displayAttribute("name_$lang", false, $lang);


        return implode(" - ", $data);
    }

    public function getWideDisplay($lang = "ar")
    {
        $data = array();
        $link = array();
        $parentObj = $this->het("parent_id");
        if ($parentObj) {
            list($data[0], $link[0]) = $parentObj->displayAttribute("name_$lang", false, $lang);
        }

        list($data[1], $link[1]) = $this->displayAttribute("name_$lang", false, $lang);


        return implode(" - ", $data);
    }

    public function getFinancialEmployee()
    {
        $org_unit_id = $this->getVal("org" . "unit_id");
        $objEmpl = new WbranchEmployee();
        $objEmpl->select("org" . "unit_id", $org_unit_id);
        $objEmpl->select("hierarchy_level_enum", 200);
        $objEmpl->select("active", 'Y');

        if ($objEmpl->load()) {
            return $objEmpl;
        } else return null;
    }



    public function updateWorkBranchList($lang = "ar")
    {
        $errors_arr = [];
        $infos_arr = [];

        $cityList = $this->get("branch_city_mfk");
        foreach ($cityList as $cityItem) {
            /**
             * @var City $cityItem
             */
            $city_code = $cityItem->getCityCode();
            $city_name_ar = $cityItem->getVal("city_name");
            $city_name_en = $cityItem->getVal("city_name_en");
            $branch_name_ar = $this->getVal("name_ar") . " فرع $city_name_ar";
            $branch_name_en = $this->getVal("name_en") . " branch $city_name_en";
            $branch_company_code = $this->getVal("company_code") . "-" . $city_code;

            $branchObj = WorkBranch::loadByMainIndex($this->id, $branch_company_code, true, $branch_name_ar, $branch_name_en);
            $action = $branchObj->is_new ? "created" : "updated";
            $infos_arr[] = "Branch $branch_name_en $action";
            list($error, $info) = $branchObj->copyMotherSettings($lang);
            if ($error) $error_arr[] = $error;
            if ($info) $info_arr[] = $info;
            list($error, $info) = $branchObj->importParentPricesConfig($lang);
            if ($error) $error_arr[] = $error;
            if ($info) $info_arr[] = $info;

            $branchObj->set("branch_city_mfk", ",");
            $branchObj->set("branch", "Y");
            $branchObj->set("city_id", $cityItem->id);
            $branchObj->commit();
        }





        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }


    protected function getOtherLinksArray($mode, $genereLog = false, $step = "all")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $otherLinksArray = $this->getOtherLinksArrayStandard($mode);
        $my_id = $this->getId();
        $parent_id = $this->getVal("parent_id");
        $org_unit_id = $this->getVal("org" . "unit_id");
        if (!$parent_id) $parent_id = $my_id;
        $displ = $this->getDisplay($lang);

        /* we should keep this commented because we can not add buses with otherLink concept as this table has both unique indexes 
           to avoid duplicate errors we genere bus examples ans reel buses

        if ($mode == "mode_busList") {
            unset($link);
            $link = array();
            $title = "إضافة مركبة جديدة";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Bus&currmod=btb&sel_work_branch_id=$my_id&sel_example=N&sel_reel=Y";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }


        if ($mode == "mode_exampleBusList") {
            unset($link);
            $link = array();
            $title = "إضافة نموذج مركبة جديد";
            $title_detailed = $title . "لـ : " . $displ;
            if ($parent_id and ($parent_id != $my_id)) {
                $title .= " خاص بهذا الفرع";
            }
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Bus&currmod=btb&sel_work_branch_id=$my_id&sel_example=Y&sel_reel=N";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }*/

        if ($mode == "mode_workBranchList") {
            unset($link);
            $link = array();
            $title = "إضافة فرع جديد";
            $title_detailed = $title . "لـ : " . $displ;
            $branch_order = $this->getRelation("workBranchList")->count() + 1;
            $branch_name_ar = $this->getVal("name_ar") . " فرع $branch_order";
            $branch_name_en = $this->getVal("name_en") . " branch $branch_order";
            $branch_company_code = $this->getVal("company_code") . "-" . $branch_order;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=WorkBranch&currmod=btb&sel_parent_id=$my_id&sel_company_code=$branch_company_code&sel_name_ar=$branch_name_ar&sel_name_en=$branch_name_en";
            $link["TITLE"] = $title;
            $link["BF-ID"] = 104071;
            $otherLinksArray[] = $link;
        }

        if (($mode == "mode_employeeList") and $parent_id) {
            unset($link);
            $link = array();
            $title = "إضافة موظف جديد للفرع";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=WbranchEmployee&currmod=btb&sel_org" . "unit_id=$org_unit_id";
            $link["TITLE"] = $title;
            $link["BF-ID"] = 104071;
            $otherLinksArray[] = $link;
        }

        if (($mode == "mode_busConventionList") and $parent_id) {
            unset($link);
            $link = array();
            $title = "إضافة اتفاقية جديدة";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=BusConvention&currmod=btb&sel_tbranch_id=$my_id&sel_org" . "unit_id=$parent_id";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }

        if (($mode == "mode_travelerDistributionList")) {
            unset($link);
            $link = array();
            $title = "إضافة طريقة توزيع جديدة";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=TravelerDistribution&currmod=btb&sel_work_branch_id=$my_id";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_hotelList") {
            unset($link);
            $link = array();
            $title = "إضافة فندق جديد";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Hotel&currmod=btb&sel_work_branch_id=$my_id";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_travelTemplateList") {
            unset($link);
            $link = array();
            $title = "إضافة برنامج جديد";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=TravelTemplate&currmod=btb&sel_work_branch_id=$my_id";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_branchSeatPriceList") {
            unset($link);
            $link = array();
            $title = "إدارة زيادات الأسعار حسب صنف المقعد ";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_qedit.php&cl=BranchSeatPrice&currmod=btb&id_origin=$my_id&class_origin=WorkBranch&module_origin=btb&newo=-1&limit=30&ids=all&fixmtit=$title_detailed&fixmdisable=1&fixm=work_branch_id=$my_id&sel_work_branch_id=$my_id&return_mode=1";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_workBenifitList") {
            unset($link);
            $link = array();
            $title = "تعديل نسب الأرباح المبرمجة ";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_qedit.php&cl=WorkBenifit&currmod=btb&id_origin=$my_id&class_origin=WorkBranch&module_origin=btb&newo=-1&limit=30&ids=all&fixmtit=$title_detailed&fixmdisable=1&fixm=work_branch_id=$my_id&sel_work_branch_id=$my_id&return_mode=1";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;

            unset($link);
            $link = array();
            $title = "إضافة نسبة ربح مبرمجة جديدة";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=WorkBenifit&currmod=btb&sel_work_branch_id=$my_id";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }

        if ($mode == "mode_yperiodList") {
            unset($link);
            $link = array();
            $title = "إضافة فترة موسمية جديدة";
            $title_detailed = $title . "لـ : " . $displ;
            $link["URL"] = "main.php?Main_Page=afw_mode_edit.php&cl=Yperiod&currmod=btb&sel_work_branch_id=$my_id";
            $link["TITLE"] = $title;
            $link["UGROUPS"] = array();
            $otherLinksArray[] = $link;
        }



        return $otherLinksArray;
    }

    public function beforeMaj($id, $fields_updated)
    {
        if ($fields_updated["city_mfk"] or $fields_updated["city_id"]) {
            $this->addInMfk("city_mfk", $this->getVal("city_id"));
        }

        return true;
    }

    public function copyMainPartnerPrograms($lang = "ar")
    {
        $errors_arr = [];
        $infos_arr = [];

        $mamlakaObj = self::loadById(1);
        list($err, $info) = $this->copyMotherSettings($lang, true, $mamlakaObj);
        if ($err) $errors_arr[] = $err;
        if ($info) $infos_arr[] = $info;
        list($err, $info) = $this->copyMotherPrograms($lang, $mamlakaObj);
        if ($err) $errors_arr[] = $err;
        if ($info) $infos_arr[] = $info;

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    public function copyMotherPrograms($lang = "ar", $parentObj = null)
    {
        if (!$parentObj) $parentObj = $this->het("parent_id");

        $errors_arr = array();
        $ttCount = 0;
        $ttCountUpdate = 0;

        if ($parentObj) {
            /*
                     $file_dir_name = dirname(__FILE__); 
                     // 
                     */

            $travelTemplateList = $parentObj->get("travelTemplateList");
            /**
             * @var TravelTemplate travelTemplateItem
             */
            foreach ($travelTemplateList as $travelTemplateItem) {

                list($error, $info, $ttObj) = $travelTemplateItem->copyMeToOtherCompany($this->getId());
                if ($error) $errors_arr[] = $error;
                if ($ttObj->is_new) $ttCount++;
                else $ttCountUpdate++;
            }

            if (count($errors_arr) > 0) return array(implode("<br>\n", $errors_arr), "");
            else return array("", "تم بحمد الله نسخ $ttCount  من البرامج الجدد و تحديث $ttCountUpdate  من البرامج الموجودة سابقا  من الشركة الأم " . $parentObj->getDisplay($lang) . " إلى الفرع " . $this->getDisplay($lang));
        } else {

            return array("please define parent company", "");
        }
    }

    public function copySettingsToChilds($lang = "ar")
    {
        $workBranchList = $this->get("workBranchList");
        $error_arr = array();
        $info_arr = array();
        foreach ($workBranchList as $workBranchItem) {
            list($error, $info) = $workBranchItem->copyMotherSettings($lang);
            if ($error) $error_arr[] = $error;
            if ($info) $info_arr[] = $info;
        }

        return array(implode("<br>\n", $error_arr), implode("<br>\n", $info_arr));
    }

    /*
    public function calcCode()
    {
        $parentObj = $this->het("parent_id");

        if ($parentObj) return $parentObj->calcCode();
        else {
            $code = trim(AfwStringHelper::hzmArabicToLatinRepresentation($this->getVal("name_$lang")));
            $code = strtoupper(substr($code, 0, 3));
            return $code;
        }
    }*/

    public function copyMotherSettings($lang = "ar", $commit = true, $parentObj = null)
    {
        if (!$parentObj) $parentObj = $this->het("parent_id");

        $errors_arr = array();
        if ($parentObj) {


            $except_fields = array("org" . "unit_id" => true, "parent_id" => true, "name_ar" => true, "name_en" => true, "branch_city_mfk" => true);
            $except_if_filled_fields = array("city_id" => true,);
            $this->copyDataFrom($parentObj, $except_fields, $except_if_filled_fields);
            if ($commit) $this->commit();
            return array("", "تم بحمد الله نسخ نفس إعدادات العمل من الشركة الأم " . $parentObj->getDisplay($lang) . " إلى الفرع " . $this->getDisplay($lang));
        } else {

            return array("please define parent company", "");
        }
    }

    public function updateOstool($lang = "ar")
    {
        $errors_arr = array();
        $infos_arr = array();
        $bCount = 0;
        $bCountUpdate = 0;

        $busList = $this->get("exampleBusList");
        /**
         * @var Bus $busItem
         */
        foreach ($busList as $busItem) {
            list($error, $info, $bObj) = $busItem->genereRealBusListFromThisExample($lang);
            if ($error) $errors_arr[] = $error;
            if ($info) $infos_arr[] = $info;
            if ($busItem->is_new) $bCount++;
            else $bCountUpdate++;
        }

        $infos_arr[] = "تم بحمد الله نسخ $bCount  من المركبات الجديدة و تحديث $bCountUpdate  من المركبات الموجودة سابقا  من الشركة الأم " . $this->getDisplay($lang) . " إلى الفرع " . $this->getDisplay($lang);

        if (count($errors_arr) > 0) return array(implode("<br>\n", $errors_arr), "");
        else return array("", implode("<br>\n", $infos_arr));
    }

    public function copyMotherBusExamples($lang = "ar")
    {
        $parentObj = $this->het("parent_id");

        $errors_arr = array();
        $bCount = 0;
        $bCountUpdate = 0;

        if ($parentObj) {
            $busList = $parentObj->get("exampleBusList");
            /**
             * @var Bus $busItem
             */
            foreach ($busList as $busItem) {
                list($error, $info, $bObj) = $busItem->copyMeToOtherCompany($this->getId());
                if ($error) $errors_arr[] = $error;
                if ($busItem->is_new) $bCount++;
                else $bCountUpdate++;
            }

            if (count($errors_arr) > 0) return array(implode("<br>\n", $errors_arr), "");
            else return array("", "تم بحمد الله نسخ $bCount  من المركبات الجديدة و تحديث $bCountUpdate  من المركبات الموجودة سابقا  من الشركة الأم " . $parentObj->getDisplay($lang) . " إلى الفرع " . $this->getDisplay($lang));
        } else {

            return array("Please define parent company", "");
        }
    }

    public function copyMotherHotels($lang = "ar")
    {
        $parentObj = $this->het("parent_id");

        $errors_arr = array();
        $hCount = 0;
        $hCountUpdate = 0;

        if ($parentObj) {
            $hotelList = $parentObj->get("hotelList");
            /**
             * @var Hotel $hotelItem
             */
            foreach ($hotelList as $hotelItem) {
                list($error, $info, $bObj) = $hotelItem->copyMeToOtherCompany($this->getId());
                if ($error) $errors_arr[] = $error;
                if ($hotelItem->is_new) $hCount++;
                else $hCountUpdate++;
            }

            if (count($errors_arr) > 0) return array(implode("<br>\n", $errors_arr), "");
            else return array("", "تم بحمد الله نسخ $hCount  من الفنادق الجديدة و تحديث $hCountUpdate  من الفنادق الموجودة سابقا  من الشركة الأم " . $parentObj->getDisplay($lang) . " إلى الفرع " . $this->getDisplay($lang));
        } else {

            return array("Please define parent company", "");
        }
    }



    public function newBusExample($lang = "ar")
    {
        $nextBusExampleNum = $this->relExampleBusList()->count() + 1001;
        $nextBusExampleCode = "XXX " . $nextBusExampleNum;
        $bus = Bus::loadByBusNum($this->id, 0, $nextBusExampleNum, $nextBusExampleCode, true);
        $bus->set("example", "Y");
        $bus->set("reel", "N");

        $action = $bus->is_new ? "إنشاء" : "تحديث";
        return array("", "تم بحمد الله $action الباص : $nextBusExampleCode ");
    }


    public function genereCategorizedSeatsPrices($lang = "ar")
    {
        $file_dir_name = dirname(__FILE__);
        // require_once("$file_dir_name/../btb/branch_seat_price.php");

        $seat_categories = explode(",", trim($this->getVal("seat_category_men"), ","));
        $bsp_added = 0;
        //$bsp_updated = 0;
        foreach ($seat_categories as $seat_category) {
            $bsp = BranchSeatPrice::loadByMainIndex($this->getId(), $seat_category, $create_obj_if_not_found = true);
            if ($bsp->is_new) {
                $bsp_added++;
                $bsp->set("supp_pct", "0.0");
                $bsp->commit();
            }
        }

        return array("", "تم بحمد الله تحديث $bsp_added صنف مقعد جديد");
    }

    public function genereHotelPricings($lang = "ar", $hotelUnique = null)
    {
        $errors_arr = array();

        $hprCount = 0;
        $hprCountUpdate = 0;

        if (true) {
            $file_dir_name = dirname(__FILE__);
            // require_once("$file_dir_name/../btb/hotel_pricing.php");
            if ($hotelUnique) {
                $hotelList = array();
                $hotelList[$hotelUnique->getId()] = $hotelUnique;
            } else {
                $hotelList = $this->get("hotelList");
            }
            foreach ($hotelList as $hotelItem) {
                for ($roombed_enum = 1; $roombed_enum <= 6; $roombed_enum++) {
                    for ($weekPeriod = 1; $weekPeriod <= 2; $weekPeriod++) {
                        for ($typePeriod = 1; $typePeriod <= 2; $typePeriod++) {

                            $hprObj = HotelPricing::loadByMainIndex($hotelItem->getId(), $roombed_enum, $weekPeriod, $typePeriod, $yperiod_id = 0, $create_obj_if_not_found = true);

                            if ($hprObj->is_new) $hprCount++;
                            else $hprCountUpdate++;
                        }
                    }
                }
            }

            if (count($errors_arr) > 0) return array(implode("<br>\n", $errors_arr), "");
            else {
                $info_res = "تم بحمد الله انشاء $hprCount  من جداول التسعيرات الجديدة التي تحتاج ادخال الأسعار فيها و تم بحمد الله العثور على $hprCountUpdate  من الجدوال مسعرة سابقا ";

                return array("", $info_res);
            }
        } else {

            return array("please .....", "");
        }
    }

    public function genereNextTravels($lang = "ar")
    {
        $travelTemplateList = $this->get("travelTemplateList");
        $errors_arr = array();
        $infos_arr = array();
        foreach ($travelTemplateList as $travelTemplateItem) {
            /**
             * @var TravelTemplate $travelTemplateItem
             */
            list($is_ok, $dataErr) = $travelTemplateItem->isOk(true, true);
            if ($is_ok) {
                list($err, $info) = $travelTemplateItem->genereNextTravels($lang = "ar");
                if ($err) {
                    $errors_arr[] = "أخطاء  في توليد الرحلات القادمة للبرنامج  : " . $travelTemplateItem->getDisplay($lang);
                    $errors_arr[] = $err;
                }

                $infos_arr[] = $info;
            } else {
                $errors_arr[] = "أخطاء في البرنامج  : " . $travelTemplateItem->getDisplay($lang);
                $errors_arr[] = implode("<br>\n", $dataErr);
            }
        }

        return AfwFormatHelper::pbm_result($errors_arr, $infos_arr);
    }

    /**
     * This method returns all comapnies who have with me a convention on a specific bus $on_unique_bus_id
     * if $on_unique_bus_id is let zero then we consider all my buses
     * $as = bus ==> means we look convention list with me as bus branch
     * $as = travel ==> means we look convention list with me as travel branch  
     */

    public function getMyConventionnedCompanyList($on_unique_bus_id = 0, $parent = true, $as = "bus")
    {
        $companyList = array();
        if ($parent) {
            $parentObj = $this->het("parent_id");
            if ($parentObj) $companyList = $parentObj->getMyConventionnedCompanyList($on_unique_bus_id, $parent);
        }

        $conventionList = $this->get("${as}ConventionList");
        foreach ($conventionList as $busConventionItem) {
            if ($busConventionItem->isRelatedToBus($on_unique_bus_id)) {
                $travelBranchObj = $busConventionItem->het("tbranch");
                if (!$travelBranchObj) $travelBranchObj = $busConventionItem->het("tcompany");
                if ($travelBranchObj) $companyList[$travelBranchObj->id] = $travelBranchObj;
            }
        }

        return $companyList;
    }
    // should be only called by bus owner company ==> hasBusActivity()

    // osolete trop complique, a repenser !
    /**
     * @param Bus $busUnique
     * @param WorkBranch $travelCompanyUnique
     */
    public function genereTravelProgramsAndBusPricings($lang = "ar", $return_program_list = false, $busUnique = null, $travelCompanyUnique = null, $travelTemplateUnique = null)
    {
        $errors_arr = array();
        $infos_arr = array();

        $bpCount = 0;
        $bpCountUpdate = 0;

        $bprCount = 0;
        $bprCountUpdate = 0;

        $programList = array();

        if (true) {

            $wbYperiodList = $this->get("yperiodList");
            $travelCompanyList = array();
            if (!$travelCompanyUnique) $travelCompanyList[] = $this;
            else $travelCompanyList[] = $travelCompanyUnique;


            $travelTemplateListCount = 0;

            foreach ($travelCompanyList as $travelCompanyItem) {
                if ($travelTemplateUnique) {
                    $travelTemplateList = array();
                    $travelTemplateList[] = $travelTemplateUnique;
                } else $travelTemplateList = $travelCompanyItem->get("travelTemplateList");
                $travelTemplateListCount += count($travelTemplateList);

                foreach ($travelTemplateList as $travelTemplateItem) {
                    /**
                     * @param TravelTemplate $travelTemplateItem
                     */
                    list($error, $info, $travelProgramObj, $travel_duration) = $travelTemplateItem->genereMyTravelProgram();
                    $travel_duration_r = round($travel_duration);
                    if ($travelProgramObj) {
                        $travelProgramObj->genereNames();
                        $programList[$travelProgramObj->getDisplay($lang) . "-" . $travel_duration_r . "days"] = array('travelProgram' => $travelProgramObj, 'duration' => $travel_duration_r);
                        $infos_arr[] = "تم انشاء برنامج " . $travelProgramObj->getDisplay($lang) . " لمدة " . $travel_duration_r . " يوم";
                    }
                    if ($error) $errors_arr[] = $error;
                    if ($travelProgramObj->is_new) $bpCount++;
                    else $bpCountUpdate++;
                }
                // $file_dir_name = dirname(__FILE__);
                // require_once("$file_dir_name/../btb/bus_pricing.php");
                if ($busUnique) {
                    $busList = array();
                    $busList[$busUnique->getId()] = $busUnique;
                } else {
                    $busList = $this->get("busList");
                }

                $workedBuses = [];

                foreach ($busList as $busItem) {
                    $parent_bus_id = $busItem->getVal("parent_bus_id");
                    if ($parent_bus_id > 0) {
                        $busForWork = $busItem->het("parent_bus_id");
                    } else {
                        $busForWork = $busItem;
                    }
                    if ($busForWork and $busForWork->id and !$workedBuses[$busForWork->id]) {
                        foreach ($programList as $programItem) {
                            for ($weekPeriod = 1; $weekPeriod <= 2; $weekPeriod++) {
                                for ($typePeriod = 1; $typePeriod <= 2; $typePeriod++) {
                                    if ($typePeriod == 2) {
                                        $yperiodList = $wbYperiodList;
                                    } else {
                                        $yperiodList = [0 => null];
                                    }
                                    foreach ($yperiodList as $yperiodItemId => $yperiodItem) {
                                        $travelProgramObject = $programItem["travelProgram"];
                                        $bprObj = BusPricing::loadByMainIndex($busForWork->id, $travelProgramObject->id, $programItem["duration"], $weekPeriod, $typePeriod, $yperiodItemId, $create_obj_if_not_found = true);
                                        if ($bprObj->is_new) $bprCount++;
                                        else $bprCountUpdate++;
                                    }
                                }
                            }
                        }
                        $workedBuses[$busForWork->id] = true;
                    }
                }
            }



            if ($return_program_list)  return $programList;
            else {
                if (count($errors_arr) > 0) return array(implode("<br>\n", $errors_arr), implode("<br>\n", $infos_arr));
                else {
                    $infos_arr[] = "تم بحمد الله  : <br>";
                    $infos_arr[] = "1. مراجعة $travelTemplateListCount برنامج رحلة<br>";
                    $infos_arr[] = "2. انشاء $bpCount  من فئات البرامج الجدد <br>";
                    $infos_arr[] = "3. تحديث $bpCountUpdate  من فئات البرامج الموجودة سابقا <br>";
                    $infos_arr[] = "4. انشاء $bprCount  من جداول التسعيرات الجديدة التي تحتاج ادخال الأسعار فيها<br>";
                    $infos_arr[] = "5. العثور على $bprCountUpdate  من الجدوال مسعرة سابقا <br>";

                    return array("", implode("<br>\n", $infos_arr));
                }
            }
        } else {

            return array("please .....", "");
        }
    }

    protected function getPublicMethods()
    {
        $objme = AfwSession::getUserConnected();
        $pbms = array();

        if (true) {
            if ($this->estActive()) {


                if (($objme->isAdmin()) or ($objme->hasRole("btb", 333))) {


                    $color = "green";
                    $title_ar = "نسخ برامج الشركة الأم";
                    $pbms["xc123Z"] = array(
                        "METHOD" => "copyMotherPrograms",
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 8,
                    );

                    $color = "green";
                    $title_ar = "نسخ إعدادات العمل من الشركة الأم";
                    $pbms["hh1Ob5"] = array(
                        "METHOD" => "copyMotherSettings",
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 2,
                    );

                    $color = "blue";
                    $title_ar = "نسخ إعدادات الأسعار من الشركة الأم";
                    $pbms["hpr18t"] = array(
                        "METHOD" => "importParentPricesConfig",
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 10,
                    );


                    $color = "yellow";
                    $title_ar = "استيراد/تحديث الفنادق من الشركة الأم";
                    $methodName = "copyMotherHotels";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => $this->stepOfAttribute("hotelList"),
                    );



                    $color = "blue";
                    $title_ar = "تحديث اسطول المركبات";
                    $pbms["hw8ty5"] = array(
                        "METHOD" => "updateOstool",
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => $this->stepOfAttribute("busList"),
                    );

                    $color = "yellow";
                    $title_ar = "نسخ نماذج المركبات من الشركة الأم";
                    $methodName = "copyMotherBusExamples";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => $this->stepOfAttribute("exampleBusList"),
                    );
                }
                if ($this->isMother()) {

                    $color = "green";
                    $title_ar = "إنشاء/تحديث فروع الشركة";
                    $methodName = "updateWorkBranchList";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => $this->stepOfAttribute("workBranchList"),
                    );

                    if (($objme->isAdmin()) or ($objme->hasRole("btb", 333))) {

                        $color = "red";
                        $title_ar = "نسخ إعدادات العمل وبرامج الشريك الرئيسي";
                        $pbms["xc123Z"] = array(
                            "METHOD" => "copyMainPartnerPrograms",
                            "COLOR" => $color,
                            "LABEL_AR" => $title_ar,
                            "PUBLIC" => true,
                            "BF-ID" => "",
                            "HZM-SIZE" => 12,
                            "STEP" => 1,
                        );
                        $color = "green";
                        $title_ar = "نسخ إعدادات العمل إلى الفروع";
                        $pbms["hh1Ob5"] = array(
                            "METHOD" => "copySettingsToChilds",
                            "COLOR" => $color,
                            "LABEL_AR" => $title_ar,
                            "PUBLIC" => true,
                            "BF-ID" => "",
                            "HZM-SIZE" => 12,
                            "STEP" => 2,
                        );
                    }
                }

                $color = "yellow";
                $title_ar = "إضافة نموذج مركبة";
                $pbms["hh1Ob5"] = array(
                    "METHOD" => "newBusExample",
                    "COLOR" => $color,
                    "LABEL_AR" => $title_ar,
                    "PUBLIC" => true,
                    "BF-ID" => "",
                    "HZM-SIZE" => 12,
                    "STEP" => $this->stepOfAttribute("exampleBusList"),
                );

                if (($objme->isAdmin()) or ($objme->hasRole("btb", 333))) {
                    $color = "green";
                    $title_ar = "تحديث البرامج وجدول تسعيرات المركبات";
                    $methodName = "genereTravelProgramsAndBusPricings";
                    $pbms["aadf78"] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "HZM-SIZE" => 12,
                        "STEP" => 8,
                        // "STEP" => $this->stepOfAttribute("busPricingList"),
                    );

                    $color = "green";
                    $title_ar = "تحديث إعدادات أسعار المقاعد المصنفة";
                    $methodName = "genereCategorizedSeatsPrices";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 10,
                    );

                    $color = "orange";
                    $title_ar = "تحديث بيانات الشركة";
                    $methodName = "updateMeFromOrgunit";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 1,
                    );



                    $color = "green";
                    $title_ar = "تحديث جدول تسعيرات الفنادق";
                    $methodName = "genereHotelPricings";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 9,
                    );


                    $color = "green";
                    $title_ar = "تحديث الرحلات المقبلة";
                    $pbms["xc123B"] = array("METHOD" => "genereNextTravels", "COLOR" => $color, "LABEL_AR" => $title_ar, "PUBLIC" => true, "BF-ID" => "", 'STEP' => 11);


                    $color = "green";
                    $title_ar = "تحديث حالة الرحلات";
                    $methodName = "moveTravelsToNewStatus";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 11,
                    );

                    /*
                    $color = "orange";
                    $title_ar = "استيراد قوالب المركبات الافتراضية";
                    $methodName = "importDefaultBusTemplates";
                    $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        "METHOD" => $methodName,
                        "COLOR" => $color,
                        "LABEL_AR" => $title_ar,
                        "PUBLIC" => true,
                        "BF-ID" => "",
                        "HZM-SIZE" => 12,
                        "STEP" => 5,
                    );*/
                } else die("rafik 12345");
            } else die("rafik 123456789");
            /*
                 if((!$this->estDraft()) and (!$this->estSubmitted()))
                 {
                    $color = "blue";
                    $title_ar = "تم بحمد اللهت المراجعة وأرغب في التقديم"; 
                    $pbms["xa784T"] = array("METHOD"=>"submitPractice",
                                    "COLOR"=>$color, "LABEL_AR"=>$title_ar, 
                                    "PUBLIC"=>true, "BF-ID"=>"", "HZM-SIZE" =>12,
                                    'MODE' =>array("mode_submitted_hh"=>true),);
                 }
                 */
        }

        return $pbms;
    }




    public function beforeDelete($id, $id_replace)
    {
        $server_db_prefix = AfwSession::currentDBPrefix();

        if ($id) {
            if ($id_replace == 0) {
                // FK part of me - not deletable 
                // btb.bus-الشركة المالكة للمركبة	org unit_id  أنا تفاصيل لها-OneToMany

                $obj = new Bus();
                $obj->where("org" . "unit_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Buss(s) as Orgunit";
                    return false;
                }
                $this->execQuery("delete from ${server_db_prefix}btb.bus where org" . "unit_id = '$id' and active='N'");

                // btb.work_branch-الشركة الأم	parent_id  أنا تفاصيل لها-OneToMany
                $obj = new WorkBranch();
                $obj->where("parent_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Work branchs(s) as Parent";
                    return false;
                }
                $this->execQuery("delete from ${server_db_prefix}btb.work_branch where parent_id = '$id' and active='N'");

                // btb.bus _convention-المؤسسة	org unit_id  أنا تفاصيل لها-OneToMany
                /*
                $obj = new BusConvention();
                $obj->where("org"."unit_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Bus conditions(s) as company";
                    return false;
                }
                $this->execQuery("delete from ${server_db_prefix}btb.bus _convention where work_branch_id = '$id' and active='N'");

                // btb.bus _convention-الفرع	tbranch_id  أنا تفاصيل لها-OneToMany

                $obj = new BusConvention();
                $obj->where("tbranch_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Bus conditions(s) as branch";
                    return false;
                }
                $this->execQuery("delete from ${server_db_prefix}btb.bus _convention where tbranch_id = '$id' and active='N'");

                // btb.bus _convention-مؤسسة المركبة	bus_company_id  أنا تفاصيل لها-OneToMany

                $obj = new BusConvention();
                $obj->where("bus_company_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Bus conditions(s) as bus company";
                    return false;
                }
                $this->execQuery("delete from ${server_db_prefix}btb.bus _convention where bus_company_id = '$id' and active='N'");

                // btb.bus _convention-فرع مؤسسة المركبة	bus_branch_id  أنا تفاصيل لها-OneToMany

                $obj = new BusConvention();
                $obj->where("bus_branch_id = '$id' and active='Y' ");
                $nbRecords = $obj->count();
                if ($nbRecords > 0) {
                    $this->deleteNotAllowedReason = "Used in some Bus conditions(s) as bus branch";
                    return false;
                }
                $this->execQuery("delete from ${server_db_prefix}btb.bus _convention where bus_branch_id = '$id' and active='N'");
                */


                // FK part of me - deletable 



                // FK not part of me - replaceable 



                // MFK

            } else {
                // FK on me 
                /*
                // btb.bus _convention-المؤسسة	work_branch_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.bus _convention set work_branch_id='$id_replace' where work_branch_id='$id' ");
                // btb.bus _convention-الفرع	tbranch_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.bus _convention set tbranch_id='$id_replace' where tbranch_id='$id' ");
                // btb.bus _convention-مؤسسة المركبة	bus_company_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.bus _convention set bus_company_id='$id_replace' where bus_company_id='$id' ");
                // btb.bus _convention-فرع مؤسسة المركبة	bus_branch_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.bus _convention set bus_branch_id='$id_replace' where bus_branch_id='$id' ");
                */
                // btb.bus-الشركة المالكة للمركبة	work_branch_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.bus set work_branch_id='$id_replace' where work_branch_id='$id' ");
                // btb.work_branch-الشركة الأم	parent_id  أنا تفاصيل لها-OneToMany
                $this->execQuery("update ${server_db_prefix}btb.work_branch set parent_id='$id_replace' where parent_id='$id' ");


                // MFK


            }
            return true;
        }
    }

    public function afterUpdate($id, $fields_updated, $disableAfterCommitDBEvent = false)
    {
        $this->createUpdateMyOrgunit();
    }

    public function afterInsert($id, $fields_updated, $disableAfterCommitDBEvent = false)
    {
        $this->createUpdateMyOrgunit();
        $lang = AfwLanguageHelper::getGlobalLanguage();


        if ($this->getId() > 0) {
            $parent = $this->het("parent_id");
            if ($parent) {
                $this->copyMotherSettings($lang, false);
                /*
        نسخ البرامج فيه نظر
                $this->copyMotherPrograms($lang);
                */
            } else {
                // copy from convenient example of WorkBranch
                // should be more intelligent and use some config than each new compny copy same config than 
                // friend company after aythorization
                $stdWB = WorkBranch::loadById(1);
                $this->copyMotherSettings($lang, false, $stdWB);
            }
        }
    }

    public function isMother()
    {
        return (!$this->isBranch());
    }

    public function isBranch()
    {
        $parent_id = $this->getVal("parent_id");
        return ($parent_id > 0 and $this->sureIs("branch"));
    }

    public function hasHotelActivity()
    {
        return $this->hasTravelActivity();
    }

    public function hasBusActivity()
    {
        if ($this->findInMfk("work_service_mfk", 1)) return true;
        if ($this->findInMfk("work_service_mfk", 2)) return true;

        return false;
    }

    public function hasTravelActivity()
    {
        if ($this->findInMfk("work_service_mfk", 3)) return true;
        if ($this->findInMfk("work_service_mfk", 4)) return true;
        if ($this->findInMfk("work_service_mfk", 5)) return true;
        if ($this->findInMfk("work_service_mfk", 6)) return true;
        if ($this->findInMfk("work_service_mfk", 7)) return true;

        return false;
    }



    public function attributeIsApplicable($attribute)
    {
        if ($attribute == "employeeList") {
            return true; //(!$this->isMother()); 
        }

        // to simplify the plateform the branch can not have sub-branches
        if ($attribute == "workBranchList") return $this->isMother();

        if ($attribute == "busConventionList") {
            return ($this->hasTravelActivity());
        }

        if ($attribute == "travelConventionList") {
            return ($this->hasBusActivity());
        }

        if ($attribute == "branch_city_mfk") {
            return ($this->isMother());
        }


        if ($attribute == "parent_id") {
            return ($this->isBranch());
        }

        if ($attribute == "account_in_parent") {
            return ($this->isBranch());
        }

        if ($attribute == "travelTemplateList") {
            return ($this->hasTravelActivity());
        }

        if ($attribute == "travelList") {
            return ($this->hasTravelActivity());
        }

        if ($attribute == "hotelList") {
            return ($this->hasHotelActivity());
        }

        if ($attribute == "exampleBusList") {
            return ($this->hasBusActivity());
        }

        if ($attribute == "busList") {
            return ($this->hasBusActivity());
        }

        if (($attribute == "nb_days_anticipate") or
            ($attribute == "nb_travel_anticipate") or
            ($attribute == "nb_days_before_booking") or
            ($attribute == "nb_days_auto_bus_stop") or
            ($attribute == "pct_authorise_new_bus") or
            ($attribute == "start_open_bus") or
            ($attribute == "pct_before_new_bus") or
            ($attribute == "nb_days_auto_bus_middle") or
            ($attribute == "conditions")
        ) {
            return ($this->hasTravelActivity());
        }














        return true;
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

    public function getFieldGroupInfos($fgroup)
    {
        if ($fgroup == "param1") return array("name" => $fgroup, "css" => "pct_50");
        if ($fgroup == "param2") return array("name" => $fgroup, "css" => "pct_50");
        if ($fgroup == "param3") return array("name" => $fgroup, "css" => "pct_50");
        if ($fgroup == "conds") return array("name " => $fgroup, "css" => "pct_50");
        //if($fgroup=="seat_category_men") return array("name_$lang"=>$fgroup, "css"=>"pct_100 height_auto");


        return array("name" => $fgroup, "css" => "none");
    }

    public static function list_of_work_service_mfk()
    {
        $list_of_items = array();
        $list_of_items[1] = "وجود اسطول مركبات حقيقية تحت تصرفي";  //   
        $list_of_items[2] = "استخدام مركبات افتراضية تحدد لاحقا";  //   
        $list_of_items[3] = "رحلات بدون إقامة";  //   
        $list_of_items[4] = "رحلات مع إقامة";  //   
        $list_of_items[5] = "رحلات مخصصة من العميل";  //   
        $list_of_items[6] = "رحلات العمرة";  //   
        $list_of_items[7] = "رحلات الحج";  //
        $list_of_items[8] = "إعادة تأجير غرف الفنادق";  //
        return  $list_of_items;
    }






    public function getDateInfo($hdate)
    {

        $lang = AfwLanguageHelper::getGlobalLanguage();
        $report_arr = array();
        list($weekday, $weekdayname) = AfwDateHelper::weekDayOfHijriDate($hdate, $lang);

        // when we consider a day is weekend for hotel
        // my choice is : thursday, friday, saturday
        $weekend = (($weekday == 5) or ($weekday == 6) or ($weekday == 7));

        if ($weekend) {
            $week_period_enum = 1;
            $report_arr[] = "رحلة في نهاية الأسبوع يوم " . $weekdayname;
        } else {
            $week_period_enum = 2;
            $report_arr[] = "رحلة في وسط الأسبوع يوم :  " . $weekdayname;
        }

        $file_dir_name = dirname(__FILE__);

        // require_once("$file_dir_name/../btb/yperiod.php");

        list($period_type_enum, $yperiod_id, $yperiod_name, self::$myPeriodList[$this->getId()]) = Yperiod::getLocalHoliday($hdate, $this->getId(), self::$myPeriodList[$this->getId()]);
        $report_arr[] = "الفترة : " . $yperiod_name;

        return array($week_period_enum, $period_type_enum, $yperiod_id, implode(" &larr; ", $report_arr));
    }

    public function getGregPeriodInfo($departure_gdate, $departure_time, $arrival_gdate, $arrival_time)
    {
        $departure_date = AfwDateHelper::gregToHijri($departure_gdate);
        $arrival_date = AfwDateHelper::gregToHijri($arrival_gdate);
        return $this->getPeriodInfo($departure_date, $departure_time, $arrival_date, $arrival_time);
    }

    /**
     * @param string $departure_date in hijri format
     * @param string $departure_time in 24h format
     * @param string $arrival_date in hijri format
     * @param string $arrival_time in 24h format
     * @return array [$week_period_enum, $period_type_enum, $yperiod_id, $days_nb, $report_str]
     */

    public function getPeriodInfo($departure_date, $departure_time, $arrival_date, $arrival_time)
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        $report_arr = array();
        // @todo
        // decide depending on options if we consider $departure_date or $arrival_date or middle between them to decide if weekend/mawssem etc...
        $consider_date = $departure_date;
        $consider_time = $departure_time;



        $days_nb = 0;
        list($weekday, $weekdayname) = AfwDateHelper::weekDayOfHijriDate($consider_date, $lang);
        $report_arr[] = "التاريخ الهجري: $consider_date &larr; (weekday=$weekday, weekdayname=$weekdayname)";
        // @todo متى تعتبر الرحلة الويكاند
        // إذا كان يوم الانطلاق يوم الاربعاء أو الخميس أو الجمعة  
        // weekend in KSA
        $weekend = (($weekday == 4) or ($weekday == 5) or ($weekday == 6));

        if ($weekend) {
            $week_period_enum = 1;
            $report_arr[] = "رحلة في نهاية الأسبوع أي " . $weekdayname . " الساعة $consider_time";
        } else {
            $week_period_enum = 2;
            $report_arr[] = "رحلة في وسط الأسبوع أي :  " . $weekdayname . " الساعة $consider_time";
        }
        // load KSA holidays from config (mawassem)
        // and check if $departure_date is mawssem
        // @todo

        $file_dir_name = dirname(__FILE__);

        // require_once("$file_dir_name/../btb/yperiod.php");

        list($period_type_enum, $yperiod_id, $yperiod_name, $myPeriodList[$this->getId()]) = Yperiod::getLocalHoliday($consider_date, $this->getId(), self::$myPeriodList[$this->getId()]);
        $report_arr[] = "الفترة : " . $yperiod_name;
        // @todo
        $days_nb = AfwDateHelper::hijriDateDiff($arrival_date, $departure_date, $round = true);

        return array($week_period_enum, $period_type_enum, $yperiod_id, $days_nb, implode(" &larr; ", $report_arr));
    }


    /**
     * @param int  $level_enum, 
     * @param int  $travel_program_id, 
     * @param int  $days_nb, 
     * @param int  $week_period_enum, 
     * @param int  $period_type_enum, 
     * @param int  $yperiod_id
     */
    public function getWorkBenifit($level_enum, $travel_program_id, $days_nb, $week_period_enum, $period_type_enum, $yperiod_id)
    {
        $workBenifit = 0.0;

        if ($this->myWorkBenifitList === null) $this->myWorkBenifitList = $this->get("workBenifitList");
        foreach ($this->myWorkBenifitList as $workBenifitItem) {
            if ($workBenifitItem->feets($level_enum, $travel_program_id, $days_nb, $week_period_enum, $period_type_enum, $yperiod_id)) {
                $workBenifit = floatval($workBenifitItem->getVal("benifit"));
                break;
            }
        }

        return $workBenifit;
    }


    public function getSeatSupplement($categoryId)
    {
        $branchSeatSupplement = 0.0;

        if ($this->myBranchSeatSupplementList === null) $this->myBranchSeatSupplementList = $this->get("branchSeatPriceList");
        foreach ($this->myBranchSeatSupplementList as $branchSeatSupplementItem) {
            if ($branchSeatSupplementItem->isFor($categoryId)) {
                $branchSeatSupplement = floatval($branchSeatSupplementItem->getVal("supp_pct"));
                break;
            }
        }

        return $branchSeatSupplement;
    }


    public function calcTomorrow_15()
    {
        return AfwDateHelper::addXDaysToGregDate(15, date("Y-m-d"));
    }


    public function getAccountCompany()
    {
        $parentCompanyObj = null;
        if ($this->sureIs("account_in_parent")) {
            $parentCompanyObj =  $this->het("parent_id");
        }

        if (!$parentCompanyObj) {
            $accountCompanyObj = $this;
        } else {
            $accountCompanyObj = $parentCompanyObj->getAccountCompany();
        }


        return $accountCompanyObj;
    }

    public function getMyBranchsId($mine_also = true, $implode = true)
    {
        $ids_arr = $this->relWorkBranchList()->resetWhere()->getIds();
        if ($mine_also) $ids_arr[] = $this->getId();

        if ($implode) return implode(",", $ids_arr);
        else return $ids_arr;
    }

    public function optionAutoApproveSeatPricesEnabled()
    {
        // @todo from settings
        return true;
    }


    public function importParentPricesConfig($lang = "ar")
    {
        $err_arr = [];
        $inf_arr = [];
        $war_arr = [];

        $companyParentObj = $this->het("parent_id");
        if (!$companyParentObj) return ["NO company parent", ""];

        $this->set("seat_category_men", $companyParentObj->getVal("seat_category_men"));
        $this->commit();

        if (!$companyParentObj) {
            $err_arr[] = "No parent company for this company";
        } else {
            list($exists, $updated, $inserted) =
                AfwDataMigrator::copyDetailsFromSourceToDestination($companyParentObj, $this, "yperiodList", "work_branch_id", "Yperiod", true);
            $inf_arr[] = "Year Period List : $exists exists, $updated updated, $inserted inserted";

            list($exists, $updated, $inserted) =
                AfwDataMigrator::copyDetailsFromSourceToDestination($companyParentObj, $this, "workBenifitList", "work_branch_id", "WorkBenifit", true);
            $inf_arr[] = "Work Benifit List : $exists exists, $updated updated, $inserted inserted";

            list($exists, $updated, $inserted) =
                AfwDataMigrator::copyDetailsFromSourceToDestination($companyParentObj, $this, "branchSeatPriceList", "work_branch_id", "BranchSeatPrice", true);
            $inf_arr[] = "Branch Seat Price List : $exists exists, $updated updated, $inserted inserted";
        }




        // throw new AfwRuntimeException(var_export($inf_arr,true));
        return AfwFormatHelper::pbm_result($err_arr, $inf_arr, $war_arr, $sep = "<br>\n");
    }



    public function importDefaultBusTemplates($lang = "ar")
    {
        list($err_arr, $inf_arr) = BusTemplate::importDefaultBusTemplatesTo($this->id, $lang);
        // throw new AfwRuntimeException(var_export($inf_arr,true));
        return AfwFormatHelper::pbm_result($err_arr, $inf_arr, null, $sep = "<br>\n");
    }

    public function moveTravelsToNewStatus($lang = "ar")
    {
        list($err_arr, $inf_arr) = TravelService::moveTravelsToNewStatus(null, $this, $managed_status = array(10 => true, 20 => true, 30 => true, 40 => true, 50 => true, 60 => true, 70 => true, 80 => true,));
        // throw new AfwRuntimeException(var_export($inf_arr,true));
        return AfwFormatHelper::pbm_result($err_arr, $inf_arr, null, $sep = "<br>\n");
    }


    public function hasOption($option)
    {
        // @todo add following work options :


        // compute seats prices depending on eah bus pricing : disable currently @todo if needed
        // otherwise get seats prices from seats prices configured for each travel template 
        if ("compute_seats_prices") return false;

        // compute room prices depending on eah hotel pricing : disabled currently @todo if needed
        // otherwise get room prices from sakan prices configured for each travel template 
        if ("compute_sakan_prices") return false;


        // seat_category_benefit means :
        // الربح بحسب صنف المقعد
        if ($option == "seat_category_benefit") return false;


        // bus_booking_before means :
        // اشتراط أن يكون المركبة تم تأجيره مبدئيا قبل فتح حجز المقاعد
        // هذا الخيار لا ينصح به في البداية حتى يتمرس المشرف على استخدام النظام
        // ولا تتعطل برامجه في فترة يحتاج فيها المرونة إلى حين تترتب أموره 
        if ($option == "bus_booking_before") return false;

        return $this->sureIs($option);
    }

    public function getPartialAmountCanBePaid($total)
    {
        // @todo from settings
        $pct = 30.0;
        $min_first_part = 80.0;
        // if difference is very small we pay total amount mandatory
        $min_diff = 20.0;
        if ($total < $min_first_part + $min_diff) return $total;

        $return = round($pct * $total / 1000) * 10;
        if ($return < $min_first_part) $return = $min_first_part;

        return $return;
    }

    public function getPointsForCompletePayment($total_amount)
    {
        // @todo points policy of company can differ
        return round($total_amount / 10.0);
    }




    public function isEasyAttribute($attribute)
    {
        // return false;
        return $this->isEasyAttributeNotOptim($attribute);
    }

    public function isFormulaEasyAttribute($attribute)
    {
        // return false;
        return $this->isFormulaEasyAttributeNotOptim($attribute);
    }

    public function isObjectEasyAttribute($attribute)
    {
        // return false;
        return $this->isObjectEasyAttributeNotOptim($attribute);
    }

    public function isListObjectEasyAttribute($attribute)
    {
        // return false;
        return $this->isListObjectEasyAttributeNotOptim($attribute);
    }

    public function getCompanyCrmCode()
    {
        list($crm_code,) = explode("-", $this->getVal("company_code"));
        if (!$crm_code) {
            $orgunitObj = $this->het("orgunit_id");
            $crm_code = $orgunitObj->getCompanyCrmCode();
        }

        if (!$crm_code) {
            $companyParentObj = $this->het("parent_id");
            if ($companyParentObj) $crm_code = $companyParentObj->getCompanyCrmCode();
        }


        return $crm_code;
    }


    public function getNbStars()
    {
        // @todo calculated from customer satisfaction survey participation + other critreas as respecting BISAT rules, pay ontime, updates ontime etc....
        if ($this->id == 1) return 5;
        if ($this->id == 2) return 5;
        return $this->id % 4 + 1;
    }

    public static function getBranchIdsFromBranchCode(string $branch_code): string
    {
        $branch_code = trim($branch_code);
        if (!$branch_code) return "0";

        $branchObj = new WorkBranch();
        $branchObj->where("company_code like '$branch_code%' and active='Y'");
        $ids_arr = $branchObj->loadCol("id");
        return implode(",", $ids_arr);
    }

    public static function getMainBranchFromBranchCode(string $branch_code): WorkBranch|null
    {
        $branch_code = trim($branch_code);
        if (!$branch_code) return null;

        $branchObj = new WorkBranch();
        $branchObj->where("company_code = '$branch_code' and active='Y'");
        if ($branchObj->load()) return $branchObj;
        return null;
    }

    public static function getCurrentBranchIds(): string
    {
        list($branch_code,) = AfwSession::currentBranchCode();
        if ($branch_code == "bisat") return "";
        return WorkBranch::getBranchIdsFromBranchCode($branch_code);
    }

    public static function getCurrentMainBranch(): WorkBranch|null
    {
        list($branch_code,) = AfwSession::currentBranchCode();
        return WorkBranch::getMainBranchFromBranchCode($branch_code);
    }

    public static function getCurrentBranchIdsCond($col = "work_branch_id"): string
    {
        $branchIds = self::getCurrentBranchIds();
        if (!$branchIds) return "1=1"; // no branch restriction
        return "$col in (0, $branchIds)";
    }
}
