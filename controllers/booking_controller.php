<?php

class BookingController extends AfwStepsController
{

        private $travelObject = null;

        public function prepareMenuTokens($lang, $role, $selected_menu, $options)
        {

                $login_template = AfwSession::config("customer-login-template", "login");
                list($current_branch, $current_branch_explanation) = AfwSession::currentBranchCode();
                $module = UfwUrlManager::currentURIModule();
                $company = AfwSession::currentCompany();
                $login_out_css = "sign-in";
                $login_out_cl = "login $login_template";
                $login_page = "$login_template.php";

                $login_title = AfwLanguageHelper::translateKeyword("LOGIN", $lang);
                $logout_title = AfwLanguageHelper::translateKeyword("LOGOUT", $lang);

                $login_out_css = "sign-out";
                $login_out_cl = "logout $login_template";
                $logout_page = "logout.php";

                if (!$options["system_date_format"]) $options["system_date_format"] = AfwSession::currentSystemDateFormat();

                if (($options["system_date_format"] != "greg") and ($lang == "ar")) {
                        $hijri_date = AfwDateHelper::currentHijriDate("hdate_long", $DateSeparator = "/");
                        // die("hijri_date=$hijri_date");
                        $hijri_date_arr = explode($DateSeparator, $hijri_date);
                        $display_date_year = $hijri_date_arr[3];
                        $display_date_day = $hijri_date_arr[1];
                        $display_date_month = $hijri_date_arr[2];
                } else {
                        $display_date_day = date("d");
                        $display_date_month = AfwDateHelper::getFullMonthName(date("m"), $lang);
                        $display_date_year = date("Y");
                }
                $customerMe = AfwSession::getCustomerConnected();
                $welcome_user = "";
                if ($customerMe) {
                        // $me_id = $customerMe->id;

                        $user_full = $customerMe->getShortDisplay($lang);
                        $user_type_name = $customerMe->decode("customer_type_id");
                        $user_type_id = $customerMe->getVal("customer_type_id");

                        $welcome = $customerMe->translate("welcome", $lang);
                        $welcome_user = "<span> $welcome </span><br>$user_full<p>$user_type_name</p>";
                        $user_picture = $customerMe->getCustomerPicture();
                        $user_account_page = "traveler_account.php";
                        $user_account_page_title = "حساب المسافر";
                        $ord = $customerMe->id % 5;
                        $user_bg_class = "ubg" . $ord;
                } else {
                        $user_picture = '<i class="hzm-container-center hzm-vertical-align-middle hzm-icon-std hzm-user-account fa-login"></i></a>';
                        $user_account_page = "traveler_login.php";
                        $user_account_page_title = "تسجيل الدخول للمسافر";
                        $user_bg_class = "ubg0";
                }

                $welcome_div = "";
                if ($customerMe) {
                        $welcome_div = "<div class=\"title_company_user\">$welcome_user</div>";
                }
                $module_languages = AfwSession::config("crm-front-languages", ["ar" => true, "en" => true]);
                $run_mode_var = AfwSession::config("run_mode_var", "run_mode");
                $run_mode = AfwSession::config($run_mode_var, "");
                if ($run_mode) $run_mode = "-" . $run_mode;

                $data_tokens = array();

                $data_tokens["logo-width"] = AfwSession::config("logo-width", 42, "display", "force-client", $company);
                $data_tokens["logo-height"] = AfwSession::config("logo-height", 42, "display", "force-client", $company);
                $data_tokens["title-width"] = AfwSession::config("title-width", 100, "display", "force-client", $company);
                $data_tokens["orgunit_name_s"] = "<!--";
                $data_tokens["orgunit_name_e"] = "-->";

                $enable_search_box = AfwSession::config("crm_enable_search_box", false);
                if ($enable_search_box) {
                        $data_tokens["enable_search_box_s"] = "";
                        $data_tokens["enable_search_box_e"] = "";
                } else {
                        $data_tokens["enable_search_box_s"] = "<!-- ";
                        $data_tokens["enable_search_box_e"] = " -->";
                }

                if ($options["no_calendar"]) {
                        $data_tokens["calendar_item_s"] = "<!-- ";
                        $data_tokens["calendar_item_e"] = " -->";
                } else {
                        $data_tokens["calendar_item_s"] = "";
                        $data_tokens["calendar_item_e"] = "";
                }

                $data_tokens["user_picture"] = $user_picture;
                $data_tokens["user_bg_class"] = $user_bg_class;
                $data_tokens["user_account_page"] = $user_account_page;
                $data_tokens["user_account_page_title"] = $user_account_page_title;
                $data_tokens["search_here"] = AfwLanguageHelper::translateKeyword("Search here", $lang);;


                $data_tokens["run_mode"] = $run_mode;
                $data_tokens["welcome_div"] = $welcome_div;
                if (!$options["img-path"]) $options["img-path"] = "pic/";
                if (!$options["img-company-path"]) $options["img-company-path"] = "../client-$company/logos";
                $data_tokens["img-path"] = $options["img-path"];
                $data_tokens["img-company-path"] = $options["img-company-path"];
                $data_tokens["img_company_path"] = $options["img-company-path"];

                if ($current_branch) $data_tokens["current_branch"] = "-" . $current_branch;
                else $data_tokens["current_branch"] = "";
                $data_tokens["current_branch_explanation"] = $current_branch_explanation;

                $data_tokens["calendar_class"] = "calendar_bloc_g";
                $data_tokens["display_date_year"] = $display_date_year;
                $data_tokens["display_date_day"] = $display_date_day;
                $data_tokens["display_date_month"] = $display_date_month;
                if ($options["no_menu"]) {
                        $data_tokens["no_menu_s"] = "<!---";
                        $data_tokens["no_menu_e"] = "--->";
                } else {
                        $data_tokens["no_menu_s"] = "";
                        $data_tokens["no_menu_e"] = "";
                }
                $data_tokens["banner_height"] = $options["banner_height"];
                $data_tokens["title_app_height"] = $options["title_app_height"];
                $data_tokens["logo_app_height"] = $options["logo_app_height"];
                $data_tokens["title_comp_height"] = $options["title_comp_height"];
                $data_tokens["logo_comp_height"] = $options["logo_comp_height"];

                $HEADER_PIC_HEIGHT = 80;

                if (!$data_tokens["logo_app_height"]) $data_tokens["logo_app_height"] = AfwSession::config("LOGO_APP_HEIGHT", $HEADER_PIC_HEIGHT);
                if (!$data_tokens["logo_app_margin_top"]) $data_tokens["logo_app_margin_top"] = AfwSession::config("LOGO_APP_MARGIN_TOP", 5);

                if (!$data_tokens["title_app_height"]) $data_tokens["title_app_height"] = AfwSession::config("TITLE_APP_HEIGHT", $HEADER_PIC_HEIGHT);
                if (!$data_tokens["title_app_margin_top"]) $data_tokens["title_app_margin_top"] = AfwSession::config("TITLE_APP_MARGIN_TOP", 5);

                if (!$data_tokens["title_comp_height"]) $data_tokens["title_comp_height"] = AfwSession::config("TITLE_COMP_HEIGHT", $HEADER_PIC_HEIGHT);
                if (!$data_tokens["title_comp_margin_top"]) $data_tokens["title_comp_margin_top"] = AfwSession::config("TITLE_COMP_MARGIN_TOP", 5);
                if (!$data_tokens["logo_comp_height"]) $data_tokens["logo_comp_height"] = AfwSession::config("LOGO_COMP_HEIGHT", $HEADER_PIC_HEIGHT);
                if (!$data_tokens["logo_comp_margin_top"]) $data_tokens["logo_comp_margin_top"] = AfwSession::config("LOGO_COMP_MARGIN_TOP", 5);


                if (!$data_tokens["banner_height"]) $data_tokens["banner_height"] = 100;
                if (!$data_tokens["logo_app_height"]) $data_tokens["logo_app_height"] = 90;
                if (!$data_tokens["title_app_height"]) $data_tokens["title_app_height"] = 90;
                if (!$options["show-banner"]) {
                        $data_tokens["no_banner_s"] = "<!-- no banner for current module";
                        $data_tokens["no_banner_e"] = "-->";
                } else {
                        $data_tokens["no_banner_s"] = "<!-- banner active for current module -->";
                        $data_tokens["no_banner_e"] = "";
                }

                if (!$options["show-scroll-banner"]) {
                        $data_tokens["no_scroll_banner_s"] = "<!-- no scroll banner for current module";
                        $data_tokens["no_scroll_banner_e"] = "-->";
                } else {
                        $data_tokens["no_scroll_banner_s"] = "<!-- scroll banner active for current module -->";
                        $data_tokens["no_scroll_banner_e"] = "";
                }
                $no_menu = (AfwSession::config("disable-menu", false) and (!$options["no-menu"]));
                if ($no_menu) {
                        $data_tokens["main_menu_item_s"] = "<!--";
                        $data_tokens["main_menu_item_e"] = "-->";
                } else {
                        $data_tokens["main_menu_item_s"] = "";
                        $data_tokens["main_menu_item_e"] = "";
                }


                if ($selected_menu) $data_tokens["main_item_css_class"] = "class='home_page'";
                else $data_tokens["main_item_css_class"] = "class='home_page active'";

                $data_tokens["register_css_class"] = "class='registerme'";
                $data_tokens["register_file"] = AfwSession::config("register_file", "user_register");




                $data_tokens["login_out_cl"] = $login_out_cl;
                $data_tokens["login_page"] = $login_page;
                $data_tokens["logout_page"] = $logout_page;
                $data_tokens["login_out_css"] = $login_out_css;
                $data_tokens["login_title"] = $login_title;
                $data_tokens["logout_title"] = $logout_title;

                $menu_template = AfwSession::currentMenuTemplate();

                $data_tokens["hzm_front_menu"] = AfwMenuConstructHelper::genereControllerMenu($menu_template, $module, $this, $lang, $module_languages, $role);

                if ((!$customerMe) and (!$no_menu)) {
                        $data_tokens["me_connected_s"] = "<!--";
                        $data_tokens["me_connected_e"] = "-->";
                        $data_tokens["me_not_connected_s"] = "";
                        $data_tokens["me_not_connected_e"] = "";
                } elseif ((!$customerMe) and ($no_menu)) {
                        $data_tokens["me_connected_s"] = "";
                        $data_tokens["me_connected_e"] = "";
                        $data_tokens["me_not_connected_s"] = "";
                        $data_tokens["me_not_connected_e"] = "";
                } else {
                        $data_tokens["me_connected_s"] = "";
                        $data_tokens["me_connected_e"] = "";
                        $data_tokens["me_not_connected_s"] = "<!--";
                        $data_tokens["me_not_connected_e"] = "-->";
                }

                $data_tokens["dark_mode"] = AfwLanguageHelper::translateKeyword("dark mode", $lang);

                $data_tokens["site_name"] = AfwSession::getCurrentSiteName($lang);
                if (!$options["bg_height"]) $options["bg_height"] = 400;
                $data_tokens["bg_height"] = $options["bg_height"];
                if (!$options["out_index_page"]) $options["out_index_page"] = "#";
                $data_tokens["out_index_page"] = $options["out_index_page"];

                return $data_tokens;
        }

        public function myViewSettings($methodName)
        {
                return array("", "btb/front_header.php", "lib/hzm/web/hzm_simple_footer.php");
        }

        /*
        public function controllerSettings($methodName)
        {
                return array("", "btb/front_header.php", ".............../simple_footer.php");
        }*/

        public function getPermanentFields()
        {
                return [
                        'tid' => array('source' => "object", 'object_field' => "travel_id"),
                        'beds' => array('source' => "object", 'object_field' => "nb_beds"),
                        'travelers' => array('source' => "object", 'object_field' => "travelers_nb"),
                        'customer_id' => array('source' => "object", 'object_field' => "crm_customer_id"),
                        'booking_id' => array('source' => "object", 'object_field' => "id"),
                ];
        }

        public function getAllFields()
        {
                return [
                        'tid' => array('source' => "object", 'object_field' => "travel_id"),
                        'beds' => array('source' => "object", 'object_field' => "nb_beds"),
                        'travelers' => array('source' => "object", 'object_field' => "travelers_nb"),
                        'customer_id' => array('source' => "object", 'object_field' => "crm_customer_id"),
                        'booking_id' => array('source' => "object", 'object_field' => "id"),
                ];
        }


        public function initObjectFromRequest($request, $mandatory)
        {
                if (!$request["booking_id"]) $request["booking_id"] = $request["bkid"];
                $booking_id = $request["booking_id"];
                if ($booking_id) {
                        $bookingObj = Booking::loadById($booking_id);
                        if (!$bookingObj) throw new AfwBusinessException("booking_id defined, but object seems to be deleted");
                        $customerObj = AfwSession::getCustomerConnected();
                        if (!$customerObj) throw new AfwAuthenticationException("your session seems to be expired, try again");
                        if ($bookingObj->getVal("crm_customer_id") != $customerObj->id)
                        // should we check the other travellers can see the booking ? @todo
                        {
                                throw new AfwBusinessException("critical error : booking hacking detected, operation not permitted, admin-security investigation and report sending ...");
                        }
                        $this->setObject($bookingObj);
                } elseif ($mandatory) throw new AfwRuntimeException("booking_id not defined in request array, can not initObjectFromRequest, request = " . var_export($request, true));
                else $this->setObject(null);

                return $request;
        }

        public function initTravelFromRequest($request)
        {
                $tid = $request["tid"];
                if (!$tid) $this->renderError(" can not instanciate travel object without the travel id");
                $this->travelObject = Travel::loadById($tid);

                return $request;
        }

        public function getTravelObject($request)
        {
                if (!$this->travelObject)  $this->initTravelFromRequest($request);
                return $this->travelObject;
        }

        public function withResidence($request)
        {
                $travelObject = $this->getTravelObject($request);
                if (!$travelObject->containResidence()) return false;
                $bookingObj = null;
                // because we are inside sensible front end 
                // component/method : AfwController/constructor 
                // we should never throw exception
                // all exceptions should be catched and managed
                try {
                        $bookingObj = $this->getObject($request, false);
                } catch (Exception $e) {
                }

                return (((!$bookingObj) and intval($request["beds"]) > 0) or
                        (intval($bookingObj->getVal("nb_beds")) > 0)
                );
        }

        /**
         * @param array $request
         * @return void
         */
        public function initAllSteps($request)
        {
                $this->addStep(
                        "conditions",
                        "الموافقة على الشروط والأحكام",
                        "موافق وأستمر",
                        "عزيزي المسافر فضلا قم بقراءة الشروط والأحكام التالية بعناية ثم الموافقة عليها للإستمرار في عملية الحجز",
                        false,
                        false
                );
                $this->addStep(
                        "authenticate",
                        "بيانات صاحب الحجز",
                        "تالي",
                        "قم بادخال بيانات صحيحة لصاحب الحجز علما وأنه سيتم استخدامها في إدارة الحجز",
                        false,
                        false
                );
                $this->addStep(
                        "customer",
                        "استكمال بيانات العميل",
                        "تالي",
                        "قم بادخال بيانات صحيحة لصاحب الحجز علما وأنه سيتم استخدام رقم الجوال في جميع عمليات التأكيد أو الالغاء أو التعديل للحجز",
                        false,
                        true
                );
                $this->addStep(
                        "seats",
                        "اختيار المقاعد",
                        "تالي",
                        "",
                        true,
                        true
                );
                if ($this->withResidence($request)) {
                        $this->addStep(
                                "sakan",
                                "اختيار السكن",
                                "تالي",
                                "",
                                true,
                                true
                        );
                }


                $this->addStep("billing", "الفاتورة التفصيلية", "الدفع", "", true, true);
                $this->addStep("paymode", "إختيار طريقة الدفع", "الدفع", "", true, true);
                $this->addStep("payment", "بيانات الدفع", "تالي", "", true, true);
                $this->addStep("ticket", "معاينة / طباعة التذكرة والعقد", "انتهى", "", true, true);
        }

        public function prepareStandard(string $method)
        {
                $custom_scripts = array();
                $custom_scripts[] = array('type' => 'css', 'path' => "./css/booker.css");

                return $custom_scripts;
        }

        /**
         * -----------------------------------------
         * @return array
         */
        protected function getSpecialDataFromRequest(array $request, string $step_name)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                $data = $request;
                if (!$data["date_system"]) $data["date_system"] = $data["ds"];
                $data["travelObj"] = $travelObj = self::getTravelObject($data);
                if ($travelObj) {
                        $data["tid"] = $travelObj->id;
                        $data["ttid"] = $travelObj->getVal("travel_template_id");
                        /**
                         * @var TravelTemplate $travelTemplateObj
                         */
                        $data["travelTemplateObj"] = $travelTemplateObj = $travelObj->het("travel_template_id");
                        $data["fx_title"] = $fx_title = $travelTemplateObj->getFxTitle($lang);
                }



                $data["can_edit_seats_and_beds"] = in_array(
                        $step_name,
                        ["conditions", "authenticate"]
                );


                $data["limit_birth_gdate"] = AfwDateHelper::addDatetimeToGregDatetime('', -14);
                $data["limit_birth_date"] = AfwDateHelper::gregToHijri($data["limit_birth_gdate"]);


                /**
                 * @var Booking $bookingObj
                 */

                $bookingObj = $data["obj"];

                $data["customer_origin"] = "nothing";

                $customerObj = $data["customerObj"] ?? null;
                if ($bookingObj) {
                        $customerObj = $bookingObj->het("crm_customer_id");
                        if ($customerObj) $data["customer_origin"] = "صاحب الحجز";
                        else $data["customer_origin"] = "حجز بدون عميل ؟؟";
                        $data["traveler_group_type_id"] = $bookingObj->getVal("traveler_group_type_id");

                        if (!$data["travelers"]) $data["travelers"] = $bookingObj->getVal("travelers_nb");
                        if (!$data["seats_fx_nb"]) $data["seats_fx_nb"] = $bookingObj->getVal("seats_fx_nb");
                        if ($data["seats_fx_nb"] < 0) $data["seats_fx_nb"] = 0;
                        if ($data["seats_fx_nb"] > $data["travelers"]) $data["seats_fx_nb"] = $data["travelers"];
                        $data["seats_m_nb"] = $data["travelers"] - $data["seats_fx_nb"];



                        $data["booking_id"] = $bookingObj->id;
                } else {
                        $data["seats_fx_nb"] = $data["travelers"]; //floor(intval($data["travelers"]) / 2);
                        $data["seats_m_nb"] = $data["travelers"] - $data["seats_fx_nb"];
                }

                if (!$customerObj) {
                        $customerObj = AfwSession::getCustomerConnected();
                        // if the customer is authenticated use his data
                        if ($customerObj) $data["customer_origin"] = "المتصل";
                }

                $data["customerObj"] = $customerObj;

                if (!$travelObj) $this->renderError("this request can not provide the travel object => " . var_export($request, true));
                if (!$data["city_id"]) $data["city_id"] = $travelObj->getVal("depart_city_id");

                $date_log = "";


                if ($customerObj) {
                        $data["mobile_readonly"] = "readonly";
                        $data["birth_date_readonly"] = "readonly";

                        if (!$data["city_id"]) $data["city_id"] = $customerObj->getVal("city_id");
                        if (!$data["customer_gender_id"]) $data["customer_gender_id"] = $customerObj->getVal("gender_id");
                        if (!$data["mobile"]) $data["mobile"] = $customerObj->getVal("mobile");
                        if (!$data["idn"]) $data["idn"] = $customerObj->getVal("idn");
                        if (!$data["first_name_ar"]) $data["first_name_ar"] = $customerObj->getVal("first_name_ar");
                        if (!$data["last_name_ar"]) $data["last_name_ar"] = $customerObj->getVal("last_name_ar");
                        if (!$data["ref_num"]) $data["ref_num"] = $customerObj->getVal("ref_num");
                        if (!$data["customer_id"]) $data["customer_id"] = $customerObj->id;
                        list($birth_gdate,) = explode(" ", $customerObj->getVal("birth_date"));
                        $data["birth_gdate"] = AfwDateHelper::inputFormatDate($birth_gdate);
                } else {
                        if (($data["date_system"] != "greg") and $request["birth_date"]) {
                                $data["birth_gdate"] = AfwDateHelper::hijriToGreg($request["birth_date"]);
                                // die("rafik dbg 261129 birth_gdate = " . $data["birth_gdate"]);
                        }


                        if (!$data["birth_gdate"]) {
                                list($default_birth_date,) = explode(" ", AfwDateHelper::addDatetimeToGregDatetime('', -40));
                                $data["birth_gdate"] = AfwDateHelper::inputFormatDate($default_birth_date);
                        } elseif ($data["mobile"]) {
                                $customerObj = CrmCustomer::loadByMobileAndBirthDate($data["mobile"], $data["birth_gdate"]);
                                $data["customer_origin"] = "بيانات الجوال وتاريخ الميلاد";
                        }
                }


                if (in_array($step_name, ["customer"])) {
                        $data["cityList"] = City::loadAll();
                        // the gender
                        $genderList = array();
                        $genderList[1] = "ذكر";
                        $genderList[2] = "انثى";
                        $data["genderList"] = $genderList;

                        $travelTemplateObj = $travelObj->het("travel_template_id");

                        /*
                        $travelerTypeListDefault = array();
                        $travelerTypeListDefault[1] = "رجال فقط";
                        $travelerTypeListDefault[3] = "عوائل";

                        $travelerTypeList = $travelTemplateObj ? $travelTemplateObj->get("traveler_type_mfk") : $travelerTypeListDefault;

                        $data["travelerTypeList"] = $travelerTypeList;*/

                        $travelerGroupTypeList = TravelerGroupType::loadAll();

                        $data["travelerGroupTypeList"] = $travelerGroupTypeList;
                }

                if ($this->stepEnteringRequireObject($step_name)) {
                        if (!$data["customer_id"]) $this->renderError("getSpecialDataFromRequest : stepEnteringRequireObject($step_name) and customer_id lost : is mandatory for the current step : 'select sakan'");
                        if (!$data["tid"]) $this->renderError("getSpecialDataFromRequest : stepEnteringRequireObject($step_name) and travel_id lost : is mandatory for the current step : 'select sakan'");
                        if (!$data["travelers"]) $this->renderError("getSpecialDataFromRequest : stepEnteringRequireObject($step_name) and travelers_nb lost : is mandatory for the current step : 'select sakan'");
                        if (!$data["booking_id"]) $this->renderError("getSpecialDataFromRequest : stepEnteringRequireObject($step_name) and booking_id lost : is mandatory for the current step : 'select sakan'");
                }

                return $data;
        }

        //++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
        /**
         * @return array
         */
        protected function finalizeDataFromRequest(array $data, string $step_name)
        {
                $tpl_name = $data["tpl_name"];
                if (!$tpl_name) $tpl_name = $step_name;
                $data["div_step"] = $this->renderInternal("btb", $tpl_name, $data);
                // if ($step_name == "payment") die("div_step of $step_name/$tpl_name is : " . $data["div_step"]);
                $data["div_navigation"] = $this->renderInternal("lib", "steps_navigate", $data);
                return $data;
        }

        /******************************** conditions step ********************************************** */

        /**
         * @param array $request
         * @return array
         */
        public function initConditionsData($request)
        {
                $data = $this->getDataFromRequest($request, "conditions");
                if ($data["logout"]) {
                        AfwSession::logout();
                }
                // die("initConditionsData returned " . var_export($data, true));
                return $data;
        }

        /**
         * @param array $request
         * @return array
         */
        public function saveConditions($request)
        {
                return $request;
        }

        /**
         * @param array $request
         * @return array
         */
        public function validateConditions($request)
        {
                return array($request, true);
        }

        /**
         * @param array $request
         * 
         */
        public function conditions($request)
        {
                $data = $this->initConditionsData($request);
                // call the view
                // die("initConditionsData returned " . var_export($data, true));
                $this->render("btb", "book", $data);
        }

        /******************************** authenticate step ********************************************** */
        /**
         * @param array $request
         * @return array
         */
        public function initAuthenticateData($request)
        {
                $data = $this->getDataFromRequest($request, "authenticate");
                return $data;
        }


        /**
         * @param array $request
         * @return array
         */
        public function validateAuthenticate($request)
        {
                // by default ok
                $request["authenticate_ok"] = true;

                // check and validate the customer                
                $request["mobile"] = AfwFormatHelper::formatMobile($request["mobile"]);
                if (!AfwFormatHelper::isCorrectMobileNum($request["mobile"])) {
                        $request["authenticate_ok"] = false;
                        $request["mobile_error"] = "رقم جوال غير صحيح";
                        $request["all_error"] .= $request["mobile_error"] . "<br>";
                }

                if ((!$request["birth_gdate"]) or (!AfwDateHelper::isCorrectGDate($request["birth_gdate"], 10, 150))) {
                        $request["authenticate_ok"] = false;
                        $request["birth_date_error"] = $request["birth_gdate_error"] = "الرجاء التثبت من تاريخ الميلاد : <br>\n
                                                      G:" . $request["birth_gdate"] . "<br>\n
                                                      H:" . $request["birth_date"] . "<br>\n " . $request["date_log"];
                        $request["all_error"] .= $request["birth_date_error"] . "<br>";
                }

                return array($request, $request["authenticate_ok"]);
        }

        /**
         * @param array $request
         * @return array
         */
        public function saveAuthenticate($request)
        {
                foreach ($request as $key => $value) $$key = $value;

                if (!$customerObj) {

                        // create or update this customer
                        $customerObj = CrmCustomer::loadByMobileAndBirthDate($mobile, $birth_gdate, true);
                        if ($travelObj and $travelObj->id and $customerObj and !$customerObj->getVal("city_id")) {
                                $customerObj->set("city_id", $travelObj->getVal("depart_city_id"));
                        }

                        //  only first time we decide this client of which branch depending on first link opened :
                        if ($customerObj->is_new) {
                                // here we save the original company of the customer (first link opened)
                                // example 1 he opened bisat-group.com so customer_orgunit_id = bisat-group = 
                                // example 1 he opened ideal-exec.com so customer_orgunit_id = ideal-exec = 
                                list($branch_code, $explanation) = AfwSession::currentBranchCode();
                                $branchOrgunit = Orgunit::loadByCRMOrHrmCode($branch_code);
                                if ($branchOrgunit) $branchOrgunitId = $branchOrgunit->id;
                                else $branchOrgunitId = BtbObject::$BISAT_ORGUNIT_ID;
                                $customerObj->set("customer_orgunit_id", $branchOrgunitId);
                        }
                        $customerObj->commit();
                }

                $request["customerObj"] = $customerObj;
                // set him as connected customer
                AfwSession::logoutCustomer();
                AfwSession::setCustomer($customerObj->id);
                $request["customer_id"] = $customerObj->id;

                // die("rafik dbbbgggg customerObj = " . var_export($request["customerObj"], true) . " auth cust : " . var_export(AfwSession::getCustomerConnected(), true));

                return $request;
        }

        /**
         * @param array $request
         * 
         */
        public function authenticate($request)
        {
                // echo("request = ".var_export($request,true)."<br><br>");
                $data = $this->initAuthenticateData($request);

                // call the view
                $this->render("btb", "book", $data);
        }

        /******************************** customer step ********************************************** */
        /**
         * @param array $request
         * @return array
         */
        public function initCustomerData($request)
        {

                $data = $this->getDataFromRequest($request, "customer");
                return $data;
        }

        /**
         * @param array $request
         * @return array
         */
        public function validateCustomer($request)
        {
                // by default ok
                $request["customer_ok"] = true;

                if (!$request["customerObj"]) {
                        $request["customer_ok"] = false;
                        $request["customer_id_error"] = "انتهت الجلسة الرجاء التعريف بالعميل من جديد";
                        $request["all_error"] .= $request["customer_id_error"] . "<br>";
                }

                if (!$request["first_name_ar"]) {
                        $request["customer_ok"] = false;
                        $request["first_name_ar_error_0"] = "الاسم الأول للعميل الزامي";
                        $request["all_error"] .= $request["first_name_ar_error_0"] . "<br>";
                }

                if (!$request["last_name_ar"]) {
                        $request["customer_ok"] = false;
                        $request["last_name_ar_error_0"] = "إسم العائلة للعميل الزامي";
                        $request["all_error"] .= $request["last_name_ar_error_0"] . "<br>";
                }

                if (!$request["customer_gender_id"]) {
                        $request["customer_ok"] = false;
                        $request["customer_gender_id_error_0"] = "جنس العميل حقل الزامي";
                        $request["all_error"] .= $request["customer_gender_id_error_0"] . "<br>";
                }

                if (!$request["traveler_group_type_id"]) {
                        $request["customer_ok"] = false;
                        $request["traveler_group_type_id_error_0"] = "مجموعة المسافرين حقل الزامي";
                        $request["all_error"] .= $request["traveler_group_type_id_error_0"] . "<br>";
                }

                return array($request, $request["customer_ok"]);
        }

        /**
         * @param array $request
         * @return array
         */
        public function saveCustomer($request)
        {
                foreach ($request as $key => $value) $$key = $value;
                // create or update this customer
                /**
                 * @var CrmCustomer $customerObj
                 */
                $customerObj->saveInfos($first_name_ar, $last_name_ar, $customer_gender_id, $city_id, 1, $ref_num);
                $cutomerConnected = AfwSession::getCustomerConnected();
                if ($cutomerConnected->id != $customerObj->id) {
                        AfwSession::setCustomer($customerObj->id);
                }

                $request["customer_id"] = $customerObj->id;
                $this->saveBookingObject($request);

                return $request;
        }

        public function saveBookingObject(array $request)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                foreach ($request as $key => $value) $$key = $value;
                /**
                 * @var Travel $travelObj
                 * @var Booking $bookingObj
                 */


                $bookingObj = $this->getObject($request, false);
                if (!$bookingObj) {
                        if (!$customer_id) $this->renderError("saveBookingObject -customer id lost");
                        if (!$tid) $this->renderError("saveBookingObject -travel id lost");
                        if (!$travelers) $this->renderError("saveBookingObject -travelers nb lost");
                        if (!$beds) $this->renderError("saveBookingObject -beds nb lost");
                        if (!$traveler_group_type_id) $this->renderError("saveBookingObject -traveler_group_type_id lost");

                        // create a booking for this travel and this customer 
                        list($bookingObj, $message) = Booking::createOrUpdateBooking($tid, $customer_id, $traveler_group_type_id, $travelers, $beds, 1, $travelObj->getVal("work_branch_id"));
                        $bookingObj->updateCustomerInfo($lang);
                        //throw new AfwRuntimeException("traveler_group_type_id = $traveler_group_type_id, booking->traveler_group_type_id = ".$bookingObj->getVal("traveler_group_type_id")."");
                        if ($message or (!$bookingObj)) $this->renderError("saveBookingObject : $message ");
                        $this->setObject($bookingObj);
                } else {
                        $bookingObj->set("travelers_nb", $travelers);
                        $bookingObj->set("seats_nb", $travelers);
                        $bookingObj->set("nb_beds", $beds);
                        $bookingObj->commit();

                        $data["booking_id"] = $bookingObj->id;
                        $data["traveler_group_type_id"] = $bookingObj->getVal("traveler_group_type_id");
                }

                // suggest for him the convenient seats depending on type of travel group
                $bookingObj->suggestSeats($lang);
        }


        /**
         * @param array $request
         * 
         */
        public function customer($request)
        {
                // echo("request = ".var_export($request,true)."<br><br>");
                $data = $this->initCustomerData($request);

                // call the view
                $this->render("btb", "book", $data);
        }



        /******************************** seats step ********************************************** */
        public function initSeatsData(array $request)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                $data = $this->getDataFromRequest($request, "seats");
                // if the customer is not authenticated raise error

                return $data;
        }

        public function busMax()
        {
                return 2;
        }

        public function validateSeats(array $request)
        {
                // by default ok
                $request["seats_ok"] = true;

                // check and validate that seats number is ok

                // check and validate that seats selected still available 


                return array($request, $request["seats_ok"]);
        }

        public function saveSeats(array $request)
        {
                $bookingObj = $this->getObject($request);
                $travelers = $request["travelers"];
                $all_seats_booked = 0;
                if (!$bookingObj) $this->renderError("saveSeats fail no booking object : how to save without booking object");
                for ($busNum = 1; $busNum <= $this->busMax(); $busNum++) {
                        $old_seats_bus = trim($bookingObj->getVal("seats_bus$busNum"), "-");
                        $new_seats_bus = trim($request["seats_bus$busNum"], "-");
                        if ($old_seats_bus != $new_seats_bus) {
                                /**
                                 * @var TRavelBus $busObj
                                 */
                                $busObj = $bookingObj->het("travel_bus$busNum" . "_id");
                                if ($busObj) {
                                        list($seats_bkng_information, $seats_bkng_error, $bus_seats_really_booked) = $busObj->applySeatsBooking($bookingObj->id, $new_seats_bus, $busNum, $travelersList = array());
                                        // if($seats_bkng_information) AfwSession::pushInformation($seats_bkng_information);
                                        if ($seats_bkng_error) {
                                                $request["seats_bus${busNum}_error"] = $seats_bkng_error;
                                                $request["all_error"] .= $seats_bkng_error . "<br>";
                                        }
                                } else {
                                        $$bus_seats_really_booked = "";
                                        $seats_bkng_error = "";
                                        if ($busNum == 1) {
                                                $this->renderError("saveSeats failed : bus object missed : bus$busNum is empty");
                                        }
                                }




                                $bookingObj->set("seats_bus$busNum", $bus_seats_really_booked);
                        } else {
                                $bus_seats_really_booked = $new_seats_bus;
                        }

                        if ($bus_seats_really_booked) {
                                $all_seats_booked += count(explode("-", $bus_seats_really_booked));
                        }
                }
                $bookingObj->commit();

                if ($all_seats_booked != $travelers) {
                        $request["all_error"] .= "عدد المقاعد المطلوبة $travelers وعدد المقاعد المحجوزة $all_seats_booked يختلفان<br>";
                }
                $request["booking_id"] = $bookingObj->id;

                return $request;
        }




        public function global_info(array $data)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                $data["step_infos"] = array();
                /**
                 * @var Booking $bookingObj
                 */
                $bookingObj = $this->getObject($data);
                /**
                 * @var CrmCustomer $custObj
                 */
                $custObj = $bookingObj->het("crm_customer_id");
                if ($bookingObj) {
                        $data["step_infos"]["رقم الحجز"] = $bookingObj->getBookingReference();
                        $data["step_infos"]["فئة المسافرين"] = $bookingObj->decode("traveler_group_type_id");
                        $data["step_infos"]["المقاعد"] = $bookingObj->my_seats_info($lang);
                        $data["step_infos"]["الفندق"] = $bookingObj->my_hotels($lang);
                        $data["step_infos"]["التاريخ"] = $bookingObj->my_dates($lang);
                        $total_amount = $bookingObj->myTotalAmount();
                        if ($total_amount) {
                                $data["step_infos"]["قيمة التذكرة"] = $total_amount . " ريال";
                        }
                }
                if ($custObj) $data["step_infos"]["صاحب الحجز"] = $custObj->getShortDisplay($lang);

                return $data;
        }

        public function seats_help(array $data)
        {
                $data["step_help"] = AfwFormatHelper::toHtml("<strong>طريقة إستخدام الإستمارة السابقة :</strong>

+1+ لا يمكن تحديد أكثر من عدد المقاعد المطلوبة
+2+ في حال أردت تغيير مقعد بآخر انقر عليه مرة أخرى لإزالة التظليل ثم ظلل على المقعد الجديد
");
                // +1+ يمكنك تعديل عدد المقاعد أو عدد السراير من الزر الأزرق اعلاه
                // +4+ يمكنك تقسيم المسافرين على أكثر من مركبة ويجب في هذه الحالة مشاركة اصدار التذكرة مع المجموعة الثانية للاستظهار بها عند الركوب

                if ($data["travelObj"]) {
                        $bookingObj = $this->getObject($data);
                        /**
                         * @var Travel $travelObj
                         * @var Booking $bookingObj
                         */

                        $travelObj = $data["travelObj"];
                        $data["bus_seats_select"] = $travelObj->getBusSeatsSelector(1, $data["travelers"], $bookingObj);
                }

                return $data;
        }

        public function seats(array $request)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                $data = $this->global_info($request);
                $data = $this->seats_help($data);
                $data = $this->initSeatsData($data);


                // call the view
                $this->render("btb", "book", $data);
        }

        /******************************** sakan step ********************************************** */
        public function initSakanData($request)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                $data = $this->getDataFromRequest($request, "sakan");
                $bookingObj = $this->getObject($data);
                $bookingObj->suggestSakan($lang);

                return $data;
        }

        public function validateSakan($request)
        {
                // by default ok
                $request["sakan_ok"] = true;
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("action validate sakan fail, no booking object : how to save without booking object");

                // check and validate that hotels and options are selected
                for ($trip = 1; $trip < $bookingObj->getTripsCount(); $trip++) {

                        if (intval($request["hotel${trip}_id"]) <= 0) {
                                $request["sakan_ok"] = false;
                                $request["hotel${trip}_id_error"] = "يجب إختيار الفندق في المدينة " . $trip;
                                $request["all_error"] .= $request["hotel${trip}_id_error"] . "<br>";
                        }

                        if (!$request["trip${trip}option"]) {
                                $request["sakan_ok"] = false;
                                $request["trip${trip}option_error"] = "يجب إختيار نوع الغرف في المدينة " . $trip;
                                $request["all_error"] .= $request["trip${trip}option_error"] . "<br>";
                        }
                }



                return array($request, $request["sakan_ok"]);
        }

        public function sakan_help($request)
        {
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("action sakan fail, no booking object : how to save without booking object");
                $arr_notes = array();
                $arr_notes[] = "انقر على خيارك للتظليل عليه";
                $arr_notes[] = "جميع خياراتك سوف تظهر مظللة باللون الأزرق";
                $nb_trips = $bookingObj->getTripsCount();
                if ($nb_trips > 2) $fondok = "الفندق في كل مدينة من مدن الإقامة";
                else $fondok = "الفندق";

                $arr_notes[] = "يتم تسكين جميع المسافرين لهذا الحجز في نفس $fondok";
                $arr_notes[] = "في حال الرغبة في اختيار فنادق متعدده يجب قسمة الحجز إلى أكثر من حجز ";

                $arr_notes[] = "قم باختيار $fondok";
                $arr_notes[] = "بعد الإطلاع على الأسعار، قم باختيار نوع السكن في الأسفل";
                $arr_notes[] = "قد يختلف السعر بحسب نوع السكن والفندق الذي تم اختياره";
                $discount = 10.0;
                $discount_name = "خصم عميل وفي";
                if ($discount) {
                        $arr_notes[] = " يوجد لديك خصم بنسبة [!!!$discount % !!!] بمسمى : [!!!$discount_name!!!]";
                        $arr_notes[] = "جميع هذه الأسعار في الأسفل بعد الخصم الذي ستظهر تفاصيله في الفاتورة قبيل السداد";
                }

                $request["step_help"] = "<div><strong>قواعد مهمة نرجوا الإطلاع عليها :</strong></div>" . AfwFormatHelper::toHtml(AfwHtmlHelper::genereBulles($arr_notes));
                return $request;
        }

        public function sakan_info($data)
        {
                /**
                 * @var Booking $bookingObj
                 */
                $bookingObj = $this->getObject($data);
                if ($bookingObj) {
                        $data_sakan = $bookingObj->getSakanSelect();
                        $data_sakan["bookingObj"] = $bookingObj;
                        $data["sakan_select"] = $this->renderInternal("btb", "sakan_divs", $data_sakan);
                }

                return $data;
        }

        public function sakan($request)
        {
                $data = $this->global_info($request);
                $data = $this->sakan_help($data);
                $data = $this->sakan_info($data);
                $data = $this->initSakanData($data);

                // call the view
                $this->render("btb", "book", $data);
        }

        public function saveSakan($request)
        {
                foreach ($request as $key => $value) $$key = $value;
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("saveSakan fail no booking object : how to save without booking object");

                for ($trip = 1; $trip < $bookingObj->getTripsCount(); $trip++) {
                        $bookingObj->set("trip${trip}_option", $request["trip${trip}option"]);
                        $bookingObj->set("hotel${trip}_id", $request["hotel${trip}_id"]);
                }
                $bookingObj->commit();

                return $request;
        }

        /******************************** billing step ********************************************** */
        public function initBillingData($request)
        {
                return $this->getDataFromRequest($request, "billing");
        }

        public function validateBilling($request)
        {
                // by default ok
                $request["billing_ok"] = true;

                // check and validate that seats number is ok

                // check and validate that seats selected still available 


                return array($request, $request["billing_ok"]);
        }

        public function billing_help(array $data)
        {
                foreach ($data as $key => $value) $$key = $value;
                list($days_limit, $days_bus_sa_limit, $bus_sa_fees, $days_cancel_limit, $cancel_fees, $hours_no_cancel_limit) = $data["travelObj"]->getCancelPolicy($beds, $travelers, $total_amount);
                $arr_notes = array();
                $arr_notes[] = "يمكنك الإطلاع على تفاصيل الفاتورة قبل السداد كما هو مفصل أدناه";
                $arr_notes[] = "قمنا بحفظ حجزك وفي حال عدم السداد خلال  $days_limit يوم سيتم الغاء حجز المقاعد والغرف ولكن بامكانك تحديث حجزك واختيار المقاعد والغرف من جديد حسب المتوفر حينئذ";
                $arr_notes[] = "في بعض البرامج يوجد خصومات خاصة للحجز والسداد المبكر";
                // bisat company limit the max of days_no_cancel_limit to 5 days = 120h
                if ($hours_no_cancel_limit <= 120) $arr_notes[] = "عند إلغاء الحجز قبل أقل من $hours_no_cancel_limit ساعة من موعد الرحلة لا يمكن استرجاع المبلغ";
                $arr_notes[] = "عند إلغاء الحجز قبل أقل من $days_cancel_limit أيام من تاريخ الرحلة، يتم خصم رسوم الإلغاء بقيمة $cancel_fees ريال";
                $arr_notes[] = "عند إلغاء الحجز قبل أقل من $days_bus_sa_limit أيام من تاريخ الرحلة، لا يتم استرجاع رسوم الحجز لصالح منصة بساط بقيمة $bus_sa_fees ريال";
                $arr_notes[] = "اطلع على مزيد من التفاصيل حول سياسة الالغاء<a href='#'> من هنا</a>";

                $data["step_help"] = "<div><strong>ما يجب معرفته قبل الدفع :</strong></div>" . AfwFormatHelper::toHtml(AfwHtmlHelper::genereBulles($arr_notes));

                return $data;
        }

        public function billing_info(array $request)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                /**
                 * @var Booking $bookingObj
                 */
                $bookingObj = $this->getObject($request);
                // throw new AfwRuntimeException("$total_amount = $bookingObj ->myTotalAmount()");
                // if(!$total_amount) list($errors, $infos, $total_amount) = 
                $bookingObj->genereBilling($lang);
                $div_billing = $bookingObj->calcDiv_billing();
                $data["bookingObj"] = $bookingObj;
                $data["div_billing"] = $div_billing;
                return $data;
        }

        public function billing(array $request)
        {
                $data = $this->global_info($request);
                $data = $this->billing_help($data);
                $data = $this->billing_info($data);
                $data = $this->initBillingData($data);

                // call the view
                $this->render("btb", "book", $data);
        }

        public function saveBilling(array $request)
        {
                foreach ($request as $key => $value) $$key = $value;
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("saveBilling fail no booking object : how to save without booking object");
                /*
                $bookingObj->set(...)
                $bookingObj->commit();
                */
                return $request;
        }

        /******************************** paymode step ********************************************** */
        public function initPaymodeData($request)
        {
                return $this->getDataFromRequest($request, "paymode");
        }

        public function validatePaymode($request)
        {
                // by default ok
                $request["paymode_ok"] = true;

                if (!$request["payment_mode_id"]) {
                        $request["paymode_ok"] = false;
                        $error_message = "قم باختيار طريقة الدفع";
                        $request["payment_mode_id_error"] = $error_message;
                        $request["all_error"] .= $error_message . "<br>";
                }

                if (abs($request["amount_to_pay"]) < 1) {
                        $request["paymode_ok"] = false;
                        $error_message =  "المبلغ الذي تم اختياره غير صحيح";
                        $request["amount_to_pay_error"] = $error_message;
                        $request["all_error"] .= $error_message . "<br>";
                }

                // check and validate that seats number is ok

                // check and validate that seats selected still available 


                return array($request, $request["paymode_ok"]);
        }

        public function paymode_help(array $data)
        {
                $arr_notes = array();
                $arr_notes[] = "قم أولا باختيار المبلغ الذي ترغب في سداده الآن";
                $arr_notes[] = "اختيارك هو المظلل عليه باللون الأزرق";
                $arr_notes[] = "سداد كامل المبلغ الآن يكسبك نقاط عميل وفي";
                $arr_notes[] = "اختر أحد طرق السداد المتاحة والمناسبة لك";
                $arr_notes[] = "هذا الحجز محفوظ في قائمة 'حجوزاتي' على يمين الشاشة";
                $arr_notes[] = "يجب تأكيد الحجز بالسداد قبل مضي 24 ساعة لضمان المقاعد";
                $data["step_help"] = "<div><strong>طريقة السداد :</strong></div>" . AfwFormatHelper::toHtml(AfwHtmlHelper::genereBulles($arr_notes));

                return $data;
        }

        public function paymode_info(array $data)
        {
                $bookingObj = $this->getObject($data);
                if (!$bookingObj) $this->renderError("action paymode fail no booking object : how to work without booking object");
                // echo("request = ".var_export($request,true)."<br><br>");
                $travelObj = self::getTravelObject($data);
                if (!$travelObj) $this->renderError("action paymode fail no travel object : how to work without travel object");

                $companyObj = $travelObj->het("work_branch_id");
                if (!$companyObj) $this->renderError("action paymode fail no company object : how to work without company object");

                $total_amount = $bookingObj->myTotalAmount();

                $data["bookingObj"] = $bookingObj;
                $data["payment_mode_id"] = $bookingObj->getVal("payment_mode_id");
                $data["total_amount"] = $total_amount;
                $data["amount_part"] = $companyObj->getPartialAmountCanBePaid($total_amount);
                $data["points"] = $companyObj->getPointsForCompletePayment($total_amount);

                return $data;
        }

        public function paymode(array $request)
        {
                $data = $this->global_info($request);
                $data = $this->paymode_info($data);
                $data = $this->paymode_help($data);
                $data = $this->initPaymodeData($data);

                // call the view
                $this->render("btb", "book", $data);
        }

        public function savePaymode($request)
        {
                foreach ($request as $key => $value) $$key = $value;
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("savePaymode fail no booking object : how to save without booking object");


                $bookingObj->set("payment_mode_id", $payment_mode_id);
                $bookingObj->set("paid_amount", $amount_to_pay);
                $bookingObj->set("full_name", $customerObj->calc("full_name") . " / " . $bookingObj->getBookingReference());
                $bookingObj->commit();

                return $request;
        }



        /******************************** payment step ********************************************** */
        public function initPaymentData(array $request)
        {
                return $this->getDataFromRequest($request, "payment");
        }

        public function validatePayment(array $request)
        {
                // by default ok
                $request["payment_ok"] = true;

                // check and validate that 

                // check and validate that ...


                return array($request, $request["payment_ok"]);
        }



        public function payment_info(array $data)
        {

                $bookingObj = $this->getObject($data);
                $travelObj = self::getTravelObject($data);
                $data["missed"] = "";
                if ($bookingObj and $travelObj) {
                        $data["bookingObj"] = $bookingObj;
                        $data["travelObj"] = $travelObj;
                        // $companyObj = $travelObj->het("work_branch_id");
                        $paymentModeObj = $bookingObj->het("payment_mode_id");
                        if ($paymentModeObj) {
                                $pm_code = $paymentModeObj->getVal("lookup_code");
                                $data["current_option"] = $pm_code;
                                $data["tpl_name"] = $pm_code . "_payment_form";
                        } else {
                                $data["missed"] .= " paymentModeObj";
                        }
                } else {
                        if (!$bookingObj) $data["missed"] .= " bookingObj";
                        if (!$travelObj) $data["missed"] .= " travelObj";
                }
                return $data;
        }

        public function payment_help(array $data)
        {
                // $total_amount = $bookingObj->myTotalAmount();
                $bookingObj = $data["bookingObj"];
                if ($bookingObj) {
                        $objWBisat = WorkBranch::loadByMainIndex(0, 'bisat');
                        if (!$objWBisat) throw new AfwRuntimeException("bisat company record not found");
                        $financialEmployee = $objWBisat->getFinancialEmployee();
                        if (!$financialEmployee) throw new AfwRuntimeException("bisat company financial employee record not found");
                        $financial_mobile = $financialEmployee->getVal("mobile");
                        if (!$financial_mobile) throw new AfwRuntimeException("bisat company financial employee mobile number not found");
                        $financial_mobile_international = AfwFormatHelper::formatMobileInternational($financial_mobile);
                        $paid_amount = $bookingObj->getVal("paid_amount");
                        $data["paid_amount"] = $paid_amount;
                        $arr_notes = array();
                        $arr_notes[] = "المبلغ المستحق<div class='payment_price'>$paid_amount</div> ريال";
                        if (($data["current_option"] == "visa") or ($data["current_option"] == "stc_pay")) {
                                $arr_notes[] = "أدخل رقم البطاقة";
                                $arr_notes[] = "أدخل الاسم الأول لصاحب البطاقة";
                                $arr_notes[] = "أدخل الرمز السر في ظهر البطاقة";
                        } elseif ($data["current_option"] == "transfer") {
                                $arr_notes[] = "تواصل واتساب مع المشرف المبين رقمه في الأسفل";
                                $arr_notes[] = "أو اضغط هنا : <a target='__whatsapp' href='https://wa.me/$financial_mobile_international'>$financial_mobile</a>";
                                $arr_notes[] = "أعلمه برقم حجزك وهو : " . $bookingObj->getBookingReference();
                                $arr_notes[] = "أعلمه بالمبلغ الذي ستقوم بتحويله";
                                $arr_notes[] = "قم بتحويل المبلغ إلى الحساب المبين في الأسفل";
                                $arr_notes[] = "أعلمه باكتمال التحويل ويفضل ارفاق السند";
                                $arr_notes[] = "دقائق وسوف يخبرك المشرف بتأكيد حجزك";
                                $arr_notes[] = "حينئذ اضغط تالي واحتفظ بصورة التذكرة إلى يوم الرحلة";
                        }

                        $data["step_help"] = "<div><strong>طريقة السداد :</strong></div>" . AfwFormatHelper::toHtml(AfwHtmlHelper::genereBulles($arr_notes));
                }

                return $data;
        }

        public function payment(array $request)
        {
                $data = $this->global_info($request);
                $data = $this->payment_info($data);
                $data = $this->payment_help($data);

                $data = $this->initPaymentData($data);


                // call the view
                $this->render("btb", "book", $data);
        }

        public function savePayment($request)
        {
                foreach ($request as $key => $value) $$key = $value;
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("savePayment fail no booking object : how to save without booking object");

                /*
                $bookingObj->set("payment_mode_id", $payment_mode_id);
                $bookingObj->set("paid_amount", $amount_to_pay);
                $bookingObj->commit();
                */
                return $request;
        }

        /******************************** ticket step ********************************************** */
        public function initTicketData($request)
        {
                $data = $this->getDataFromRequest($request, "ticket");


                $bookingObj = $this->getObject($request);
                $ticketList = array();
                $ticketList[$bookingObj->id] = $bookingObj;
                $data["ticketList"] = $ticketList;
                return $data;
        }

        public function validateTicket($request)
        {
                // by default ok
                $request["ticket_ok"] = true;

                // check and validate that 

                // check and validate that ...


                return array($request, $request["ticket_ok"]);
        }

        public function ticket($request)
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                foreach ($request as $key => $value) $$key = $value;
                $data = $this->initTicketData($request);


                $data["current_step"] = $this->getStepNumByName("ticket");

                $travelObj = self::getTravelObject($request);
                if (!$travelObj) $this->renderError("action ticket failed no travel object : how to primt ticket without travel object");

                $data["travelObj"] = $travelObj;
                /*
                $arr_notes = array();
                $arr_notes[] = "";
                $arr_notes[] = "";
                $arr_notes[] = "";
                $data["step_help"] = "<div><strong>طريقة السداد :</strong></div>".AfwFormatHelper::toHtml(AfwHtmlHelper::genereBulles($arr_notes));
                */

                $data["div_step"] = $this->renderInternal("btb", "my_bookings", $data);
                $data["div_navigation"] = $this->renderInternal("lib", "steps_navigate", $data);
                $data["hide_travel_header"] = true;

                // call the view
                $this->render("btb", "book", $data);
        }

        public function saveTicket($request)
        {
                foreach ($request as $key => $value) $$key = $value;
                $bookingObj = $this->getObject($request);
                if (!$bookingObj) $this->renderError("saveTicketData fail no booking object : how to save without booking object");

                /*
                $bookingObj->set("payment_mode_id", $payment_mode_id);
                $bookingObj->set("paid_amount", $amount_to_pay);
                $bookingObj->commit();
                */
                return $request;
        }
}
