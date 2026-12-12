<?php
// ------------------------------------------------------------------------------------
// ----             auto generated php class of table bus_template : bus_template - هياكل المركبات 
// ------------------------------------------------------------------------------------


$file_dir_name = dirname(__FILE__);

// old include of afw.php

class BusTemplate extends BtbObject
{

        public static $MY_ATABLE_ID = 13733;
        // إجراء إحصائيات حول هياكل المركبات 
        public static $BF_STATS_BUS_TEMPLATE = 104005;
        // إدارة هياكل المركبات 
        public static $BF_QEDIT_BUS_TEMPLATE = 104000;
        // إنشاء هيكل مركبة 
        public static $BF_EDIT_BUS_TEMPLATE = 103999;
        // الاستعلام عن هيكل مركبة 
        public static $BF_QSEARCH_BUS_TEMPLATE = 104004;
        // البحث في هياكل المركبات 
        public static $BF_SEARCH_BUS_TEMPLATE = 104003;
        // عرض تفاصيل هيكل مركبة 
        public static $BF_DISPLAY_BUS_TEMPLATE = 104002;
        // مسح هيكل مركبة 
        public static $BF_DELETE_BUS_TEMPLATE = 104001;


        public static $DATABASE                = "";
        public static $MODULE                    = "btb";
        public static $TABLE                        = "";
        public static $DB_STRUCTURE = null;

        public $category_arr = null;
        public $all_categories = null;

        public function __construct()
        {
                parent::__construct("bus_template", "id", "btb");
                BtbBusTemplateAfwStructure::initInstance($this);
        }

        public static function loadById($id)
        {
                $obj = new BusTemplate();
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


        public static function loadByMainIndex($work_branch_id, $bus_model_name, $create_obj_if_not_found = false)
        {
                $obj = new BusTemplate();
                if (!$work_branch_id) throw new AfwRuntimeException("loadByMainIndex : work_branch_id is mandatory field");
                if (!$bus_model_name) throw new AfwRuntimeException("loadByMainIndex : bus_model_name is mandatory field");


                $obj->select("work_branch_id", $work_branch_id);
                $obj->select("bus_model_name", $bus_model_name);

                if ($obj->load()) {
                        if ($create_obj_if_not_found) $obj->activate();
                        return $obj;
                } elseif ($create_obj_if_not_found) {
                        $obj->set("work_branch_id", $work_branch_id);
                        $obj->set("bus_model_name", $bus_model_name);

                        $obj->insert();
                        $obj->is_new = true;
                        return $obj;
                } else return null;
        }


        public function getDisplay($lang = "ar")
        {
                $data = array();
                $link = array();


                list($data[0], $link[0]) = $this->displayAttribute("work_branch_id", false, $lang);
                if (!$data[0]) unset($data[0]);
                list($data[1], $link[1]) = $this->displayAttribute("bus_model_name", false, $lang);


                return implode(" - ", $data);
        }





        protected function getOtherLinksArray($mode, $genereLog = false, $step = "all")
        {
                $lang = AfwLanguageHelper::getGlobalLanguage();
                $otherLinksArray = array();
                $my_id = $this->getId();
                $displ = $this->getDisplay($lang);

                if ($mode == "mode_busTemplateRowList") {
                        unset($link);
                        $my_id = $this->getId();
                        $link = array();
                        $title = "إدارة صفوف هيكل المركبة ";
                        $title_detailed = $title . "لـ : " . $displ;
                        $link["URL"] = "main.php?Main_Page=afw_mode_qedit.php&cl=BusTemplateRow&currmod=btb&id_origin=$my_id&class_origin=BusTemplate&module_origin=btb&newo=-1&limit=30&ids=all&fixmtit=$title_detailed&fixmdisable=1&fixm=bus_template_id=$my_id&sel_bus_template_id=$my_id";
                        $link["TITLE"] = $title;
                        $link["UGROUPS"] = array();
                        $otherLinksArray[] = $link;
                }

                return $otherLinksArray;
        }

        protected function getPublicMethods()
        {

                $pbms = array();

                $color = "green";
                $title_ar = "انشاء صفوف مقاعد المركبة";
                $pbms["xc123B"] = array("METHOD" => "genereBusTemplateRows", "COLOR" => $color, "LABEL_AR" => $title_ar, "ADMIN" => true, "BF-ID" => "");

                $color = "red";
                $title_ar = "إعادة صفوف مقاعد المركبة من الصفر";
                $pbms["Yc1asD"] = array("METHOD" => "resetBusTemplateRows", "COLOR" => $color, "LABEL_AR" => $title_ar, "ADMIN" => true, "BF-ID" => "");

                return $pbms;
        }

        public function resetBusTemplateRows($lang = "ar")
        {
                return $this->genereBusTemplateRows($lang, true);
        }


        public function getCols()
        {
                list($empty_columns_txt, $all_cols_txt) = explode(";", strtoupper($this->getVal("corridors_spec")));
                if (!$empty_columns_txt) $empty_columns_txt = "C";
                if (!$all_cols_txt) $all_cols_txt = "R,B,C,D,L";

                $tous_cols_txt = "R,A,B,C,X,D,E,F,G,H,L";

                $empty_columns_arr = explode(",", strtoupper($empty_columns_txt));
                $all_cols = explode(",", strtoupper($all_cols_txt));
                $tous_cols_arr = explode(",", strtoupper($tous_cols_txt));

                $removed_cols_arr = array_diff($tous_cols_arr, $all_cols);

                return array($all_cols,  $empty_columns_arr, $removed_cols_arr);
        }

        public function genereBusTemplateRows($lang = "ar", $update_seats = false)
        {
                $empty_seats_arr = explode(",", $this->getVal("remove_seats"));
                $force_seats_arr = explode(",", $this->getVal("force_seats"));
                $bus_template_id = $this->getId();
                if (!$bus_template_id) return array("Bus template object is empty", "");
                $file_dir_name = dirname(__FILE__);
                // require_once("$file_dir_name/../btb/bus_template_row.php");

                $rows_nb = intval($this->getVal("rows_nb"));
                list($all_cols,  $empty_columns_arr) = $this->getCols();

                $btr0 = new BusTemplateRow();
                $btr0->deleteWhere("bus_template_id=$bus_template_id and row_num>$rows_nb");

                $updated = 0;
                $created = 0;

                for ($row = 1; $row <= $rows_nb; $row++) {
                        $btr = BusTemplateRow::loadByMainIndex($bus_template_id, $row, $create_obj_if_not_found = true);
                        if ($btr->is_new or $update_seats) {
                                foreach ($all_cols as $col) {
                                        $lowerCol = strtolower($col);
                                        $seatCode = strtoupper($col) . $row;
                                        if ((!in_array($seatCode, $force_seats_arr)) and (
                                                in_array($col, $empty_columns_arr) or
                                                in_array($seatCode, $empty_seats_arr)
                                        )) {
                                                $wd = 0;
                                                $ln = 0;
                                        } else {
                                                $wd = 1;
                                                $ln = 1;
                                        }
                                        $btr->set("${lowerCol}_width", $wd);
                                        $btr->set("${lowerCol}_length", $ln);
                                }
                        }

                        if ($btr->is_new) $created++;
                        elseif ($update_seats) $updated++;
                        $btr->commit();
                }

                return array("", "$created : created rows, $updated updated rows for bus template : " . $this->getDisplay($lang));
        }





        public function beforeDelete($id, $id_replace)
        {
                $server_db_prefix = AfwSession::currentDBPrefix();

                if ($id) {
                        if ($id_replace == 0) {
                                // FK part of me - not deletable 


                                // FK part of me - deletable 
                                // btb.bus_template_row-هيكل المركبة	bus_template_id  أنا تفاصيل لها-OneToMany
                                $this->execQuery("delete from ${server_db_prefix}btb.bus_template_row where bus_template_id = '$id' ");


                                // FK not part of me - replaceable 
                                // btb.bus-هيكل المركبة	bus_template_id  حقل يفلتر به-ManyToOne
                                $this->execQuery("update ${server_db_prefix}btb.bus set bus_template_id='$id_replace' where bus_template_id='$id' ");
                                // btb.bus_model-هيكل المركبة	bus_template_id  حقل يفلتر به-ManyToOne
                                $this->execQuery("update ${server_db_prefix}btb.bus_model set bus_template_id='$id_replace' where bus_template_id='$id' ");



                                // MFK

                        } else {
                                // FK on me 
                                // btb.bus_template_row-هيكل المركبة	bus_template_id  أنا تفاصيل لها-OneToMany
                                $this->execQuery("update ${server_db_prefix}btb.bus_template_row set bus_template_id='$id_replace' where bus_template_id='$id' ");
                                // btb.bus-هيكل المركبة	bus_template_id  حقل يفلتر به-ManyToOne
                                $this->execQuery("update ${server_db_prefix}btb.bus set bus_template_id='$id_replace' where bus_template_id='$id' ");
                                // btb.bus_model-هيكل المركبة	bus_template_id  حقل يفلتر به-ManyToOne
                                $this->execQuery("update ${server_db_prefix}btb.bus_model set bus_template_id='$id_replace' where bus_template_id='$id' ");


                                // MFK


                        }
                        return true;
                }
        }

        public function columnEraseMe($col_num, $col, $row_num)
        {
                $bus_template_id = $this->getId();

                if (!$bus_template_id) return false;

                $erase_me = false;
                $lowerCol = strtolower($col);

                for ($rowi = 1; $rowi < $row_num; $rowi++) {
                        $rowObj = BusTemplateRow::loadByMainIndex($bus_template_id, $rowi);
                        $ln = $rowObj->getVal("${lowerCol}_length");
                        if (!$ln) $ln = 0;
                        if ($rowi + $ln > $row_num) $erase_me = true;
                }

                return $erase_me;
        }


        /**
         * @param int $work_branch_id
         */
        public static function importDefaultBusTemplatesTo($work_branch_id, $lang = "ar", $reset = true)
        {
                $err_arr = [];
                $inf_arr = [];
                $war_arr = [];

                $obj = new BusTemplate();
                $obj->select("work_branch_id", 0);
                $busTempList = $obj->loadMany();

                foreach ($busTempList as $busTempItem) {
                        $bus_model_name = $busTempItem->getVal("bus_model_name");
                        $busTempNew = BusTemplate::loadByMainIndex($work_branch_id, $bus_model_name, true);
                        if ($reset or $busTempNew->is_new) {
                                $busTempNew->copyDataFrom($busTempItem);
                                $busTempNew->commit();
                                list($exists, $updated, $inserted) = AfwDataMigrator::copyDetailsFromSourceToDestination($busTempItem, $busTempNew, "busTemplateRowList", "bus_template_id", "BusTemplateRow", true);
                                $inf_arr[] = "$exists exists, $updated updated, $inserted inserted";
                        } else {
                                $war_arr[] = $busTempNew->getDisplay($lang) . " " . $busTempNew->tm("already exists", $lang);
                        }
                }

                return AfwFormatHelper::pbm_result($err_arr, $inf_arr, $war_arr);
        }



        public static function getSeatCategHtml(
                $seat_num,
                $type,
                $who,
                $price,
                $curr,
                $left,
                $top,
                $wd,
                $hg,
                $lhg,
                $is_booking,
                $booked_by_others,
                $confirmed = false,
                $can_edit = true,
                $display_seat_num = true,
                $bus_num = 0,
                $rotate_transform = "x",
                $wanted_type = "family",
                $bus_type = "bus",
                $seat_ready = "not-ready",
                $seat_edit_link = ""
        ) {

                $seat_num_l = "b" . $bus_num . "_" . strtolower($seat_num);
                $seat_val = 0;
                if ((!$booked_by_others) and $is_booking) $seat_val = 1;
                if ($display_seat_num or $is_booking) {
                        if ($seat_edit_link) {
                                $seat_num_display = "<a class='edit-seat' target='edit-seat' href='$seat_edit_link'>$seat_num</a>";
                        } else $seat_num_display = $seat_num;
                } else $seat_num_display = "&nbsp;";

                //$seat_num_display .= $seat_val;

                $hzm_available_seat = "rafik";
                $seat_title_help = "الحمد لله وحده";


                $legend_seat_class_show = "legend_seat seat_$type";
                $legend_seat_class_show = str_replace(' ', '_', $legend_seat_class_show);
                $legend_seat_class_show = str_replace('hzm_', '', $legend_seat_class_show);

                return array($legend_seat_class_show, "<span id='$seat_num_l' alt='$bus_num' class='$hzm_available_seat $bus_type bus_seat seat_$type $seat_ready seat_rotate_$rotate_transform' title='$seat_title_help' style='left: ${left}px; top: ${top}px; width: ${wd}px; height: ${hg}px; line-height: ${lhg}px;'>$seat_num_display
                                                        </span><input type='hidden' name='seat_val_$seat_num_l'  id='seat_val_$seat_num_l' value='$seat_val' />");
        }

        /**
         * @param string $seat_num
         * @param string $type
         * @param string $categ
         * @param string $who
         * @param string $price
         * @param string $curr
         * @param int $left
         * @param int $top
         * @param int $wd
         * @param int $hg
         * @param int $lhg
         * @param bool $is_booking
         * @param bool $booked_by_others
         * @param bool $confirmed
         * @param bool $can_edit
         * @param bool $display_seat_num
         * @param int $bus_num
         * @param string $rotate_transform
         * @param string $wanted_type
         * @return array
         */
        public static function getSeatHtml(
                $seat_num,
                $type,
                $categ,
                $who,
                $price,
                $curr,
                $left,
                $top,
                $wd,
                $hg,
                $lhg,
                $is_booking,
                $booked_by_others,
                $confirmed = false,
                $can_edit = true,
                $display_seat_num = true,
                $bus_num = 0,
                $rotate_transform = "x",
                $wanted_type = "",
                $bus_type = "bus",
                $seat_ready = "not-ready",
                $seat_edit_link = "",
                $seat_title_help_advanced = "",
                $travel_seat_id = 0,
                $booking_id = 0
        ) {
                /* if ($seat_num == "L1") die("rafik debugging BusTemplate::getSeatHtml(<br>\n
                $seat_num = seat_num,<br>\n
                $type = type,<br>\n
                $who = who,<br>\n
                $price = price,<br>\n
                $curr = curr,<br>\n
                $left = left,<br>\n
                $top = top,<br>\n
                $wd = wd,<br>\n
                $hg = hg,<br>\n
                $lhg = lhg,<br>\n
                $is_booking = is_booking,<br>\n
                $booked_by_others = booked_by_others,<br>\n
                $confirmed = confirmed,<br>\n
                $can_edit = can_edit,<br>\n
                $display_seat_num = display_seat_num,<br>\n
                $bus_num = bus_num,<br>\n
                $rotate_transform = rotate_transform,<br>\n
                $wanted_type = wanted_type,<br>\n
                $bus_type = bus_type,<br>\n
                $seat_ready = seat_ready,<br>\n
                $seat_edit_link = seat_edit_link,<br>\n
                $seat_title_help_advanced = seat_title_help_advanced,<br>\n
                $travel_seat_id = travel_seat_id<br>\n
        )");*/
                $seat_num_l = "b" . $bus_num . "_" . strtolower($seat_num);
                $seat_val = 0;
                if ((!$booked_by_others) and $is_booking) $seat_val = 1;
                if ($display_seat_num or $is_booking) {
                        if ($seat_edit_link) {
                                $seat_num_display = "<a class='edit-seat' target='edit-seat' href='$seat_edit_link'>$seat_num</a>";
                        } else $seat_num_display = $seat_num;
                } else $seat_num_display = "&nbsp;";

                //$seat_num_display .= $seat_val;
                if (true) {
                        if ($can_edit) {
                                $basic_class = "hzm_available_seat";
                                $seat_title_help_basic = "$who ($price $curr)";
                        } else {
                                $basic_class = "hzm_ro_available_seat";
                                $seat_title_help_basic = "الحجز غير مسموح به الآن";
                        }

                        if (!$booked_by_others) {
                                if ($confirmed) {
                                        $hzm_available_seat = "seat_confirmed_for_me";
                                        $seat_title_help = "$who ($price $curr)";
                                } elseif ($is_booking) {
                                        $hzm_available_seat = "$basic_class seat_booking";
                                        $seat_title_help = "$who ($price $curr)";
                                } elseif ($wanted_type and ($wanted_type != "all") and ($wanted_type != $type) and ($type != "all")) {
                                        $hzm_available_seat = "seat_policy_block wt $wanted_type" . " vs $type";
                                        $seat_title_help = "$who ($price $curr)";
                                } else {
                                        $hzm_available_seat = "$basic_class";
                                        $seat_title_help = $seat_title_help_basic;
                                }
                        } elseif ($confirmed) {
                                $hzm_available_seat = "seat_confirmed";
                                // @todo : if user = employee of travel company
                                if (true) $seat_title_help = "$who ($price $curr)";
                                else $seat_title_help = $seat_title_help_basic;
                        } else {
                                $hzm_available_seat = "seat_booked";
                                // @todo : if user = employee of travel company
                                if (true) $seat_title_help = "$who ($price $curr)";
                                else $seat_title_help = $seat_title_help_basic;
                        }
                } else {
                }

                $legend_seat_class_show = "legend_seat $hzm_available_seat seat_$type";
                $legend_seat_class_show = str_replace(' ', '_', $legend_seat_class_show);
                $legend_seat_class_show = str_replace('hzm_', '', $legend_seat_class_show);

                $seat_title_help .= $seat_title_help_advanced;

                // !!!!!!!!!!! IMPORTANT !!!!!!!!!!!!!
                // keep property alt below in span of seat unchanged to keep working booking
                // process
                $seat_span_html = "<span id='$seat_num_l' tech='bnum:$bus_num tsid:$travel_seat_id bkid:$booking_id' alt='$bus_num' class='$hzm_available_seat bus_seat $bus_type seat_$type seatc_$categ $seat_ready seat_rotate_$rotate_transform' title='$seat_title_help' style='left: ${left}px; top: ${top}px; width: ${wd}px; height: ${hg}px; line-height: ${lhg}px;'>$seat_num_display
                                                        </span><input type='hidden' name='seat_val_$seat_num_l'  id='seat_val_$seat_num_l' value='$seat_val' />";
                // !!!!!!!!!!! IMPORTANT !!!!!!!!!!!!!
                return array($legend_seat_class_show, $seat_span_html);
        }

        public function busTypeCode()
        {
                if ($this->isBus()) return "bus";
                elseif ($this->isPlane()) return "plane";
                else return "car";
        }

        public function getBusSeatsHtml(
                $status_random = true,
                $vertical_turn = null,
                $categ_only = false,
                $showExample = false,
                $showLettersSeparately = true,
                $busReelSeats = []
        ) {
                $rows_nb = intval($this->getVal("rows_nb"));
                list($all_cols,  $empty_columns_arr) = $this->getCols();
                $nbCols = count($all_cols);
                //$categ_only = true;
                if ($this->isBus()) {
                        $margin_top = 30;
                        $sw = 33;
                        $sh = 33;
                        $iw = 3;
                        $ih = 3;
                        $bus_type = "bus";
                } elseif ($this->isPlane()) {
                        $margin_top = 0;
                        $sw = 22;
                        $sh = 22;
                        $iw = 2;
                        $ih = 2;
                        $bus_type = "plane";
                } else {
                        $margin_top = 0;
                        $sw = 44;
                        $sh = 44;
                        $iw = 4;
                        $ih = 4;
                        $bus_type = "car";
                }

                $seat_bloc_length = ($sw + $iw) * $rows_nb;
                if ($showLettersSeparately)
                        $space_to_show_letters = 20;
                else
                        $space_to_show_letters = 0;
                if ($this->isBus()) {
                        $driver_seat_length = 60 + $space_to_show_letters;
                } else {
                        $driver_seat_length = 0 + $space_to_show_letters;
                }

                $bus_length = $driver_seat_length + $seat_bloc_length;

                $sleft = $seat_bloc_length;

                $bus_width = $nbCols * ($sh + $ih) + 2 * $margin_top;

                $price = "110";
                $curr = "ريال";
                $type_arr = [];
                if ($showExample) {

                        $type_arr[] = "women";
                        $type_arr[] = "women";
                        $type_arr[] = "family";
                        $type_arr[] = "family";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                        $type_arr[] = "men";
                }


                $bus_template_id = $this->getId();
                if (!$bus_template_id) return null;

                $file_dir_name = dirname(__FILE__);
                // require_once("$file_dir_name/../btb/bus_template_row.php");




                $seats_html_arr = array();

                for ($row = 0; $row <= $rows_nb; $row++) {
                        if ($row > 0) $btr = BusTemplateRow::loadByMainIndex($bus_template_id, $row);
                        else $btr = null;


                        if (true) {

                                foreach ($all_cols as $icol => $col) {
                                        if (($col == "R") or ($row > 0)) {
                                                $lowerCol = strtolower($col);
                                                $attribute_length = "${lowerCol}_length";
                                                $attribute_width  = "${lowerCol}_width";

                                                if (($row == 0) or ($btr and $btr->attributeIsApplicable($attribute_length))) {
                                                        $attribute_width_val = ($row > 0) ? $btr->getVal($attribute_width) : 1;
                                                        $attribute_length_val = ($row > 0) ? $btr->getVal($attribute_length) : 1;
                                                        if ($attribute_width_val) {
                                                                $top = $margin_top + ($nbCols - 1 - $icol) * ($sh + $ih);
                                                                $left = $sleft - ($row - 1 + $attribute_length_val) * ($sw + $iw);
                                                                $wd = intval($attribute_length_val) * ($sw + $iw) - $iw;
                                                                $hg = intval($attribute_width_val) * ($sh + $ih) - $ih;
                                                                $lhg = $sh;
                                                                $seat_num = $col . $row;

                                                                if ($seat_num == "L9") {
                                                                        // throw new AfwRuntimeException("categ_only=$categ_only L9 : left=$left, top=$top:(margin_top:$margin_top + (nbCols:$nbCols - 1 - icol:$icol) * (sh:$sh + ih:$ih)), wd=$wd, hg=$hg, lhg=$lhg");
                                                                }

                                                                $seat_ready = $busReelSeats[$seat_num]['ready'];
                                                                if (!$seat_ready and $busReelSeats) $seat_ready = 'not-ready';
                                                                $seat_edit_link = $busReelSeats[$seat_num]['edit_link'];


                                                                if ($this->category_arr) {
                                                                        $type = $this->category_arr[$seat_num];
                                                                        if (!$type) $type = "normal";
                                                                } else {
                                                                        if ($row > 0) $type = $type_arr[$row - 1];
                                                                        else $type = "men";
                                                                        if (!$type) $type = "normal";
                                                                }

                                                                if ($status_random)
                                                                        $bkd = (rand(0, 7) < 3);
                                                                else
                                                                        $bkd = false;

                                                                if ($status_random)
                                                                        $conf = ($bkd and (rand(0, 7) > 3));
                                                                else
                                                                        $conf = false;

                                                                if ($vertical_turn) {
                                                                        $vertical_turn_sens = $vertical_turn["sens"];
                                                                        if ($vertical_turn_sens == "inv-watch") {
                                                                                $left2 = $top + $vertical_turn["translate_x"];
                                                                                $top2 =  $vertical_turn["translate_y"] - $left;
                                                                                $wd2 = $hg;
                                                                                $hg2 = $wd;
                                                                                $lhg2 = $lhg; // ??
                                                                        } else throw new RuntimeException("turn sens not implemented");

                                                                        if ($categ_only) list($legend_seat_class_show, $seats_html_arr[$row][$col]) =
                                                                                self::getSeatCategHtml(
                                                                                        $seat_num,
                                                                                        $type,
                                                                                        "",
                                                                                        $price,
                                                                                        $curr,
                                                                                        $left2,
                                                                                        $top2,
                                                                                        $wd2,
                                                                                        $hg2,
                                                                                        $lhg2,
                                                                                        false,
                                                                                        $bkd,
                                                                                        $conf,
                                                                                        true,
                                                                                        (!$bkd),
                                                                                        0,
                                                                                        "x",
                                                                                        "",
                                                                                        $bus_type,
                                                                                        $seat_ready,
                                                                                        $seat_edit_link
                                                                                );
                                                                        else list($legend_seat_class_show, $seats_html_arr[$row][$col]) =
                                                                                self::getSeatHtml(
                                                                                        $seat_num,
                                                                                        $type,
                                                                                        "normal",
                                                                                        "",
                                                                                        $price,
                                                                                        $curr,
                                                                                        $left2,
                                                                                        $top2,
                                                                                        $wd2,
                                                                                        $hg2,
                                                                                        $lhg2,
                                                                                        false,
                                                                                        $bkd,
                                                                                        $conf,
                                                                                        true,
                                                                                        (!$bkd),
                                                                                        0,
                                                                                        "x",
                                                                                        "",
                                                                                        $bus_type,
                                                                                        $seat_ready,
                                                                                        $seat_edit_link
                                                                                );
                                                                } else {
                                                                        if ($categ_only) {
                                                                                if ($seat_num == "L9") {
                                                                                        // throw new AfwRuntimeException("self::getSeatCategHtml(seat_num=$seat_num, type=$type, '', price=$price, curr=$curr, left=$left, top=$top, wd=$wd, hg=$hg, lhg=$lhg, false, $bkd, $conf, true, (!$bkd))");
                                                                                }

                                                                                list($legend_seat_class_show, $seats_html_arr[$row][$col]) = self::getSeatCategHtml($seat_num, $type, "", $price, $curr, $left, $top, $wd, $hg, $lhg, false, $bkd, $conf, true, (!$bkd), 0, "x", "", $bus_type, $seat_ready, $seat_edit_link);
                                                                        } else list($legend_seat_class_show, $seats_html_arr[$row][$col]) = self::getSeatHtml($seat_num, $type, "normal", "", $price, $curr, $left, $top, $wd, $hg, $lhg, false, $bkd, $conf, true, (!$bkd), 0, "x", "", $bus_type, $seat_ready, $seat_edit_link);
                                                                }
                                                        } else {
                                                                $seats_html_arr[$row][$col] = "";
                                                        }
                                                } else {
                                                        $seats_html_arr[$row][$col] = "";
                                                }
                                        }
                                }
                        }

                        unset($btr);
                }

                return array($bus_length, $seats_html_arr, $bus_width);
        }

        public function isBus()
        {

                $bus_type_id = $this->getVal("bus_type_id");
                return ($bus_type_id == 1);
        }

        public function isPlane()
        {

                $bus_type_id = $this->getVal("bus_type_id");
                return ($bus_type_id == 2);
        }

        public function isCar()
        {

                $bus_type_id = $this->getVal("bus_type_id");
                return ($bus_type_id == 3);
        }

        // الرجاء التظليل على كل المقاعد التي توافق على الجلوس عليها أنت ومن معك
        public function calcBusDiv($what = "value", $status_random = false, $bus_pic = "", $message_user = "--", $vertical_turn = null, $showLegend = false, $showAccessories = false, $showDriver = false, $busReelSeats = [])
        {
                if ($busReelSeats['categories']) $the_categories_arr = $busReelSeats['categories'];
                else $the_categories_arr = $this->category_arr;
                if (!$bus_pic) {
                        if ($this->isBus()) {
                                if ($busReelSeats['categories']) $bus_pic_class = "bus_picture";
                                else $bus_pic_class = "bus_picture_draw";
                        } elseif ($this->isPlane()) $bus_pic_class = "plane_picture";
                        else $bus_pic_class = "car_picture";
                        $bus_pic = "<div class='$bus_pic_class'></div>";
                }

                $activated_categs_index = array();
                $activated_categs_index['normal'] = true;
                foreach ($the_categories_arr as $seat_code => $category_code) {
                        $activated_categs_index[$category_code] = true;
                }

                $activated_categs = array_keys($activated_categs_index);

                $activated_categs_nums = BusSeatCategory::categoryCodesToNums($activated_categs);

                $all_the_categories_arr = BusSeatCategory::getAllCategoriesCodeAndTitle($activated_categs_nums);

                // die("rafik dbg 26111613 : all_the_categories_arr = " . var_export($all_the_categories_arr, true) . " activated_categs = " . var_export($activated_categs, true));

                // die("rafik dbg 26111611 : this categories = " . var_export($this->category_arr, true) . " bus categories = " . var_export($busReelSeats, true));
                // die("rafik dbg 26111612 : the_categories_arr = " . var_export($the_categories_arr, true));
                if (count($all_the_categories_arr) > 0) {
                        $legend = "<div class='the_legend_vertical'>
                                              <ul class='seatType makeGrid hrtlCenter appendTop20 latoRegular darkGreyText' data-radium='true'>";
                        foreach ($all_the_categories_arr as $categ_row) {
                                $code = $categ_row["code"];
                                $title = $categ_row["title"];

                                $legend .= "         <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat available_seat seat_$code'>
                                                                </span> $title
                                                        </li>";
                        }

                        $legend .= "                   </ul>
                                        </div>";
                        // debugg:
                        // return $legend;                        
                } else {
                        $message_user = "";
                        $legend = "<div class='the_legend_vertical'>
                                              <ul class='seatType makeGrid hrtlCenter appendTop20 latoRegular darkGreyText' data-radium='true'>
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='seat_policy_block legend_seat available_seat seat_family'>
                                                                </span> غير متوفر
                                                        </li>
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat available_seat seat_family'>
                                                                </span> متوفر عوائل
                                                        </li>
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat available_seat seat_men' >
                                                                </span> متوفر عزاب
                                                        </li>
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat available_seat seat_women' >
                                                                </span> متوفر نساء
                                                        </li>
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat available_seat seat_all' >
                                                                </span> متوفر للجميع
                                                        </li>  
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat seat_booked seat_all' >
                                                                </span> محجوز
                                                        </li>
                                                        <li class='makeFlex hrtlCenter' data-radium='true'>
                                                                <span class='legend_seat seat_confirmed seat_all' >
                                                                </span> مؤكد
                                                        </li>
                                                </ul>
                                        </div>";
                }
                // $show_categories_only = isset($the_categories_arr); not workinf for pure bus template
                $show_categories_only = true;

                list($bus_length, $seats_html_arr, $bus_width)
                        = $this->getBusSeatsHtml(
                                $status_random,
                                $vertical_turn = null,
                                $show_categories_only,
                                false,
                                false,
                                $busReelSeats
                        );

                if (!$seats_html_arr) return "<div>Empty Bus Template Object</div>";

                $seats_html = "";

                foreach ($seats_html_arr as $row => $seats_html_row) {
                        foreach ($seats_html_row as $col => $seat_item_html) {
                                $seats_html .= $seat_item_html . "\n";
                        }
                }

                $all_colors = array(/*"green","red",*/"blue", "black", "white", "yellow");

                $col_index = rand(0, count($all_colors) - 1);

                $buscolor = "white"; //$all_colors[$col_index];

                $bus_div_length = $bus_length + 20;

                $legend_html = $showLegend ? $legend : "";

                if ($this->isBus()) {
                        $bus_accessoiries_html = "<span class='bus_roue_r_f' style=''>&nbsp;</span>
                                                        <span class='bus_roue_r_b' style=''>&nbsp;</span>
                                                        <span class='bus_roue_l_f' style=''>&nbsp;</span>
                                                        <span class='bus_roue_l_b' style=''>&nbsp;</span>
                                                        <span class='feu_rouge_l' style=''>&nbsp;</span>
                                                        <span class='feu_rouge_r' style=''>&nbsp;</span>
                                                        <span class='retrov_l bb_$buscolor' style=''>&nbsp;</span>
                                                        <span class='retrov_bras_l' style=''>&nbsp;</span>
                                                        <span class='retrov_r bb_$buscolor' style=''>&nbsp;</span>
                                                        <span class='retrov_bras_r' style=''>&nbsp;</span>";

                        $bus_driver_html = "<div class='driverSeat'>
                                                        <span class='hzm_a driver_volan' style=''>
                                                        </span>
                                                </div>";
                } else {
                        $bus_accessoiries_html = "";
                        $bus_driver_html = "";
                }

                if (!$showAccessories) $bus_accessoiries_html = "";
                if (!$showDriver) $bus_driver_html = "";

                $bus_type = $this->busTypeCode();

                return "<div class='hzm_abc bus_div' style='width:${bus_div_length}px'>
                        <div class='$bus_type the_bus'>
                                <p class='hzm_def btb_label'>$message_user</p>
                                <span class='hidden hzm_x btb_error'>You cannot select more than  seats.
                                </span>
                                <span class='hidden hzm_x btb_error'>Please select boarding and drop point before proceeding.
                                </span>
                                <div class='bus_complete'>
                                        <div class='hzm_x bus_body bus_$buscolor'>
                                                $bus_driver_html
                                                <div class='hzm_b $bus_type bus_seats_bloc' style='width: ${bus_length}px; height: ${bus_width}px;'>
                                                        <div id='show_seats' class='hzm_c $bus_type bus_body_header'>-</div>
                                                        
                                                        $bus_accessoiries_html
                                                        
                                                        $seats_html 
                                                </div>
                                        </div>
                                        $legend_html
                                        
                                        
                                </div>
                                
                        </div>
                        $bus_pic                
                </div>";
        }

        public function getSeatCodes()
        {
                $rows_nb = intval($this->getVal("rows_nb"));

                $bus_template_id = $this->getId();
                if (!$bus_template_id) return array();

                $file_dir_name = dirname(__FILE__);
                // require_once("$file_dir_name/../btb/bus_template_row.php");

                list($all_cols,  $empty_columns_arr) = $this->getCols();


                $seats_codes_arr = array();

                for ($row = 1; $row <= $rows_nb; $row++) {
                        $btr = BusTemplateRow::loadByMainIndex($bus_template_id, $row);
                        if ($btr) {
                                foreach ($all_cols as $icol => $col) {
                                        $lowerCol = strtolower($col);
                                        $attribute_length = "${lowerCol}_length";
                                        $attribute_width  = "${lowerCol}_width";

                                        if ($btr->attributeIsApplicable($attribute_length)) {
                                                $attribute_width_val = $btr->getVal($attribute_width);
                                                $attribute_length_val = $btr->getVal($attribute_length);
                                                if ($attribute_width_val) {
                                                        $seat_num = $col . $row;
                                                        $seats_codes_arr[] = $seat_num;
                                                }
                                        }
                                }
                        }
                        unset($btr);
                }
                $seats_codes_arr[] = "R0";
                return $seats_codes_arr;
        }


        public function calcNb_seats()
        {
                if ($this->nb_seats_design) return $this->nb_seats_design;

                $bus_template_id = $this->getId();
                if (!$bus_template_id) return 0;
                $file_dir_name = dirname(__FILE__);
                // require_once("$file_dir_name/../btb/bus_template_row.php");

                list($all_cols,  $empty_columns_arr) = $this->getCols();
                $rows_nb = intval($this->getVal("rows_nb"));

                $nb_seats = 0;

                for ($row = 1; $row <= $rows_nb; $row++) {
                        $btr = BusTemplateRow::loadByMainIndex($bus_template_id, $row, $create_obj_if_not_found = false);
                        if ($btr) {
                                foreach ($all_cols as $i_col_sel => $col_sel) {
                                        $lowerCol = strtolower($col_sel);
                                        if ($btr->isAvailableSeat($lowerCol)) {
                                                $nb_seats++;
                                        }
                                }
                        }
                }
                $this->nb_seats_design = $nb_seats;
                return $nb_seats;
        }
}
