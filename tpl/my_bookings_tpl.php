<div class="booker_bg_pic">
        <div class="booker_bg">
                <?php
                /**
                 * @var array $dataxv
                 * @var Booking $bookingObj
                 */
                foreach ($dataxv as $vard => $vald) $$vard = $vald;
                foreach ($ticketList as $bookingObj) {
                        include("ticket_tpl.php");
                }
                ?>
        </div>
</div>