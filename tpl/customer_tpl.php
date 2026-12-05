<?php

/**
 * @var string $lang
 * @var string $customer_origin
 * @var string $mobile
 * @var string $idn_readonly
 * @var string $mobile_readonly
 * @var string $idn
 * @var string $fx_title
 * 
 * 
 * @var array $cityList
 * @var array $data
 * @var array $genderList
 * @var array $travelerGroupTypeList
 * 
 * @var int $customer_gender_id
 * @var int $city_id
 * @var int $traveler_group_type_id
 * 
 * @var int $seats_fx_nb
 * @var int $seats_m_nb
 */

?>
<div class="in-group-customer_data cssgroup_pct_100">

        <!-- بيانات العميل <?php echo $customer_origin ?> -->

        <div id="group_customer_data" class="" aria-expanded="true">
                <!-- fg-city_id -->
                <div id="fg-city_id" class="attrib-city_id form-group width_pct_100 ">
                        <label for="city_id" class="hzm_label hzm_data_city_id label_required">مدينة السكن : </label>
                        <?php echo AfwInputHelper::picture_dropdown(
                                $cityList,
                                "city_id",
                                $selected = array($city_id),
                                "city_id",
                                $data_images = false, // no drop dwon pictures
                                $select_width = 0, // means auto
                                $select_css = "form-control",
                                $sort_order = "",
                                $empty_option = false,  // no empty option (so required)
                                $lang
                        ); ?>
                </div>
                <!-- fg-city_id -->





                <!-- fg-customer_gender_id -->
                <div id="fg-customer_gender_id" class="attrib-customer_gender_id form-group width_pct_100 ">
                        <label for="customer_gender_id" class="hzm_label hzm_data_customer_gender_id label_required">الجنس :
                        </label>
                        <?php echo AfwInputHelper::picture_dropdown($genderList, "customer_gender_id", $selected = array($customer_gender_id), "customer_gender_id", false, 0, "form-control"); ?>
                </div>
                <!-- fg-customer_gender_id -->

                <!-- fg-first_name_ar -->
                <div id="fg-first_name_ar" class="attrib-first_name_ar form-group width_pct_100 ">
                        <label for="first_name_ar" class="hzm_label hzm_data_first_name_ar label_required">الاسم الأول بالعربية :
                        </label>
                        <input placeholder="" type="text" tabindex="0" class="form-control valid" name="first_name_ar" id="first_name_ar" dir="rtl" value="<?php echo $first_name_ar ?>" size="24" maxlength="32" onchange="" required="true" aria-invalid="false">
                        <?php echo AfwInputHelper::inputErrorsInRequest("first_name_ar", $data); ?>
                </div>
                <!-- fg-first_name_ar -->

                <!-- fg-last_name_ar -->
                <div id="fg-last_name_ar" class="attrib-last_name_ar form-group width_pct_100 ">
                        <label for="last_name_ar" class="hzm_label hzm_data_last_name_ar label_required">إسم العائلة بالعربية :
                        </label>
                        <input placeholder="" type="text" tabindex="0" class="form-control" name="last_name_ar" id="last_name_ar" dir="rtl" value="<?php echo $last_name_ar ?>" size="24" maxlength="32" onchange="" required="true">
                        <?php echo AfwInputHelper::inputErrorsInRequest("last_name_ar", $data); ?>
                </div>
                <!-- fg-last_name_ar -->

                <!-- fg-traveler_group_type_id -->
                <div id="fg-traveler_group_type_id" class="attrib-traveler_group_type_id form-group width_pct_100 ">
                        <label for="traveler_group_type_id" class="hzm_label hzm_data_traveler_group_type_id label_required">مجموعة المسافرين :
                        </label>
                        <?php echo AfwInputHelper::picture_dropdown(
                                $travelerGroupTypeList,
                                "traveler_group_type_id",
                                $selected = array($traveler_group_type_id),
                                "traveler_group_type_id",
                                $data_images = false, // no drop dwon pictures
                                $select_width = 0, // means auto
                                $select_css = "form-control",
                                $sort_order = "",
                                $empty_option = true,  // empty option exist
                                $lang,
                                $required = true // but required
                        ); ?>
                </div>
                <!-- fg-traveler_group_type_id -->

                <!-- fg-mfx -->
                <div id="fg-mfx" class="attrib-mfx form-group width_pct_100 ">
                        <div class="col big people small mfx seats-count-component search">
                                <div class="col date small">
                                        <div class="input-field">
                                                <label>
                                                        <i class="material-icons">male</i> عدد المقاعد رجال
                                                </label>
                                                <div class="seat-selector-default search">
                                                        <button type="button" class="nb_m_inc_btn" id="nb_m_inc_btn">
                                                                <i class="material-icons">add</i>
                                                        </button>
                                                        <span name="span_nb_m" id="span_nb_m"><?php echo $seats_m_nb ?>
                                                        </span>
                                                        <button type="button" class="nb_m_dec_btn" id="nb_m_dec_btn">
                                                                <i class="material-icons">remove</i>
                                                        </button>
                                                </div>
                                        </div>
                                </div>
                                <div class="col date small">
                                        <div class="input-field">
                                                <label>
                                                        <i class="material-icons">female</i>عدد المقاعد <?php echo $fx_title  ?>
                                                </label>
                                                <div class="seat-selector-default search">
                                                        <button type="button" class="nb_fx_inc_btn" id="nb_fx_inc_btn">
                                                                <i class="material-icons">add</i>
                                                        </button>
                                                        <span name="span_nb_fx" id="span_nb_fx"><?php echo $seats_fx_nb ?>
                                                        </span>
                                                        <button type="button" class="nb_fx_dec_btn" id="nb_fx_dec_btn">
                                                                <i class="material-icons">remove</i>
                                                        </button>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </div>
                <script>
                        function set_seats_m_nb(newval) {
                                travelers = parseInt($("#travelers").val());
                                if (newval > travelers) newval = travelers;
                                if (newval < 0) newval = 0;
                                $("#seats_m_nb").val(newval);
                                $("#span_nb_m").text(newval);

                                fx_val = travelers - newval;
                                $("#seats_fx_nb").val(fx_val);
                                $("#span_nb_fx").text(fx_val);
                        }

                        function set_seats_fx_nb(newval) {
                                travelers = parseInt($("#travelers").val());
                                if (newval > travelers) newval = travelers;
                                if (newval < 0) newval = 0;
                                $("#seats_fx_nb").val(newval);
                                $("#span_nb_fx").text(newval);

                                m_val = travelers - newval;
                                $("#seats_m_nb").val(m_val);
                                $("#span_nb_m").text(m_val);
                        }


                        $(document).ready(function() {
                                $("#nb_m_dec_btn").click(function() {
                                        newval = parseInt($("#seats_m_nb").val()) - 1;
                                        set_seats_m_nb(newval);
                                });

                                $("#nb_m_inc_btn").click(function() {
                                        newval = parseInt($("#seats_m_nb").val()) + 1;
                                        set_seats_m_nb(newval);
                                });

                                $("#nb_fx_dec_btn").click(function() {
                                        newval = parseInt($("#seats_fx_nb").val()) - 1;
                                        set_seats_fx_nb(newval);
                                });

                                $("#nb_fx_inc_btn").click(function() {
                                        newval = parseInt($("#seats_fx_nb").val()) + 1;
                                        set_seats_fx_nb(newval);
                                });
                        });
                </script>
                <!-- fg-mfx -->

                <!-- fg-ref_num -->
                <div id="fg-ref_num" class="attrib-ref_num form-group width_pct_100 ">
                        <label for="ref_num" class="hzm_label hzm_data_ref_num">رقم الهوية / الإقامة / جواز السفر
                        </label>
                        <input placeholder="" type="text" tabindex="0" class="form-control" name="ref_num" id="ref_num" dir="rtl" value="<?php echo $ref_num ?>" size="32" maxlength="32" aria-invalid="false">
                        <?php echo AfwInputHelper::inputErrorsInRequest("ref_num", $data); ?>
                </div>
                <!-- fg-ref_num -->
        </div>
</div>