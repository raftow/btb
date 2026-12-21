<?php

/**
 * @var Booking $bookingObj
 * @var string $lang
 * @var string $ds
 */
if ($bookingObj) {

    $my_status = $bookingObj->calcStatus("value", $translate = false);
    $travelObj = $bookingObj->het("travel_id");
    if (!$travelObj) throw new AfwRuntimeException("This travel has been deleted");

    $full_travel_date = ($ds == "hijri") ? $travelObj->fullHijriDate("travel_date") : $travelObj->fullGregDate("travel_gdate");
    $full_return_date = ($ds == "hijri") ? $travelObj->fullHijriDate("return_date") : $travelObj->fullGregDate("return_gdate");



?>
    <div class="booker_container ticket">
        <div class='hzm_attribute hzm_wd4 hzm_minibox_header0'>

            <div class='front_bloc hzm_travel_bloc ticket status_<?php echo $my_status; ?>'>
                <div class='mb_long_title my_booking'>
                    <div class='btb_my_ticket fright'>
                        حجز <?php echo $bookingObj->getBookingReference(); ?> مع <?php echo $travelObj->calcTravel_company_full_name(); ?>
                    </div>
                    <div class='btb_my_ticket fleft'>
                        <div class='booking_status status_<?php echo $my_status; ?>'><?php echo $bookingObj->status; ?> </div>
                    </div>
                </div>
                <div class='my_booking_barcode'>
                    <?php
                    $brcode = $bookingObj->getBarcodeNumber();
                    ?>
                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39+Extended+Text&display=swap" rel="stylesheet">

                    <span style="ffont-family: 'Libre Barcode 39 Extended Text';font-size: 85px;padding-right: 15px;"><?php echo $brcode; ?></span>
                </div>
                <div class='my_booking_dates'>
                    <div class='mb_med_title my_booking'>
                        <div class='btb_calendar'>
                            المغادرة <span class="btb_date"><?php echo $full_travel_date; ?></span> س <span class="btb_time"><?php echo $travelObj->printAttribute("planned_start_time");; ?> </span> <?php echo $travelObj->translateValue("start_day_part"); ?>
                        </div>
                    </div>
                    <div class='fleft mb_med_title my_booking'>
                        <div class='btb_calendar calendar_left'>
                            العودة <span class="btb_date"><?php echo $full_return_date; ?></span> س <span class="btb_time"><?php echo $travelObj->printAttribute("planned_end_time");; ?> </span> <?php echo $travelObj->translateValue("end_day_part"); ?>
                        </div>
                    </div>
                </div>

                <div class='mb_big_title my_booking'>
                    <div class='btb_minibox_big_title rightbloc'>
                        <?php echo $travelObj->calcTravel_company_logo(); ?>
                    </div>
                    <div class='btb_minibox_big_title mediumbloc'>
                        <div class="list-head">
                            <h4><span><?php echo $travelObj->calc("trip01_title");; ?></span> <?php echo $travelObj->printAttribute("depart_city_id");; ?> </h4>
                            <div class="travel_trip">
                                <i class="fas fa-bus"></i>
                                <i class="fas fa-long-arrow-alt-left"></i>
                            </div>
                            <h4><span><?php echo $travelObj->calc("trip12_title");; ?></span><?php echo $travelObj->printAttribute("city1_id");; ?> </h4>
                            <?php echo $travelObj->calc("city2_disabled_s");; ?>
                            <div class="travel_trip">
                                <i class="fas fa-bus"></i>
                                <i class="fas fa-long-arrow-alt-left"></i>
                            </div>
                            <h4><span><?php echo $travelObj->calc("trip23_title");; ?></span><?php echo $travelObj->printAttribute("city2_id");; ?> </h4>
                            <?php echo $travelObj->calc("city2_disabled_e");; ?>
                        </div>
                    </div>
                    <div class='btb_level<?php echo $travelObj->getVal("travel_level"); ?> btb_level_bloc leftbloc'>
                        <h4>
                            <span class='btb_level'>الدرجة : </span>
                            <a href='#'><span><?php echo $travelObj->showAttribute("travel_level"); ?></span></a>
                        </h4>
                    </div>
                </div>
                <div class='front_bloc btb_data_props my_booking'>
                    <div class='my_ticket_data'>
                        <div class="row booking_data">
                            <label>العميل</label>
                            <div class='btb_data_prop btb_price'>
                                <?php echo $bookingObj->decode("crm_customer_id"); ?>
                            </div>
                        </div>
                        <?php
                        if ($bookingObj->estPaid()) {
                        ?>
                            <div class="row booking_data">
                                <label>المبلغ المسدد </label>
                                <div class='btb_data_prop btb_price'>
                                    <?php echo $bookingObj->decode("paid_amount"); ?>
                                </div>
                            </div>
                            <div class="row booking_data">
                                <label>طريقة السداد </label>
                                <div class='btb_data_prop'>
                                    <?php echo $bookingObj->decode("payment_mode_id") . " " . $bookingObj->decode("payment_data"); ?>
                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="row booking_data">
                                <label>المبلغ المسدد </label>
                                <div class='btb_data_prop btb_price'>
                                    0.00
                                </div>
                            </div>
                            <div class="row booking_data">
                                <label>طريقة السداد </label>
                                <div class='btb_data_prop'>
                                    --
                                </div>
                            </div>
                        <?php
                        }
                        ?>


                        <div class="row booking_data">
                            <label>عدد المقاعد </label>
                            <div class='btb_data_prop'>
                                <?php echo $bookingObj->getVal("travelers_nb"); ?> مقعد <i class="material-icons">people</i>
                                <?php echo $bookingObj->getSeatsDescription(); ?>
                            </div>
                        </div>
                        <div class="row booking_data">
                            <label>عدد السراير </label>
                            <div class='btb_data_prop'>
                                <?php
                                if ($bookingObj->nb_beds > 0) {
                                    echo $bookingObj->nb_beds;
                                ?>
                                    سرير <i class="material-icons">hotel</i>
                                <?php
                                    echo $bookingObj->getSakanDescription();
                                } else echo "بدون سكن";
                                ?>
                            </div>
                        </div>
                        <div class="row booking_data">
                            <label>تاريخ حالة الحجز </label>
                            <div class='btb_data_prop'>
                                <?php echo $bookingObj->status_date; ?>
                            </div>
                        </div>
                        <div class="row booking_data booking_btns">
                            <div class='btb_data_prop'>
                                <a target='__travel_details' href='i.php?cn=booker&mt=preview&tid=<?php echo $travelObj->id ?>&beds=<?php echo $bookingObj->nb_beds ?>&travelers=<?php echo $bookingObj->getVal("travelers_nb") ?>&bkid=<?php echo $bookingObj->id ?>'>
                                    <div class='btb_blue btb_print'>معاينة تفاصيل الرحلة</div>
                                </a>
                            </div>
                            <?php
                            if ($bookingObj->estPaid()) {
                            ?>
                                <div class='btb_data_prop'>
                                    <a href='i.php?cn=booker&mt=tprint&bkid=<?php echo $bookingObj->id ?>'>
                                        <div class='btb_green btb_print'>طباعة التذكرة</div>
                                    </a>
                                </div>
                                <div class='btb_data_prop'>
                                    <a href='i.php?cn=booker&mt=cprint&bkid=<?php echo $bookingObj->id ?>'>
                                        <div class='btb_orange btb_print'>طباعة العقد</div>
                                    </a>
                                </div>
                            <?php
                            } elseif ($bookingObj->readyForPayment()) {
                            ?>
                                <div class='btb_data_prop'>
                                    <a href='i.php?cn=booking&tid=<?php echo $travelObj->id ?>&beds=<?php echo $bookingObj->nb_beds ?>&travelers=<?php echo $bookingObj->getVal("travelers_nb") ?>&bkid=<?php echo $bookingObj->id ?>'>
                                        <div class='btb_green btb_print'>السداد</div>
                                    </a>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class='btb_data_prop'>
                                    <a href='i.php?cn=booking&tid=<?php echo $travelObj->id ?>&beds=<?php echo $bookingObj->nb_beds ?>&travelers=<?php echo $bookingObj->getVal("travelers_nb") ?>&bkid=<?php echo $bookingObj->id ?>'>
                                        <div class='btb_green btb_print'>استكمال الحجز</div>
                                    </a>
                                </div>
                            <?php
                            }
                            ?>
                            <div class='btb_data_prop'>
                                <a href='#'>
                                    <div class='btb_red btb_print btb_cancel'>إلغاء الحجز</div>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>
<?php
}
?>