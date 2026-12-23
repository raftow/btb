<?php

class BookingArTranslator
{
    public static function initData()
    {
        $trad = [];

        $trad["booking"]["booking.single"] = "حجز";
        $trad["booking"]["booking.new"] = "جديد(ة)";
        $trad["booking"]["booking"] = "الحجوزات";
        $trad["booking"]["work_branch_id"] = "الشركة";
        $trad["booking"]["travel_id"] = "الرحلة";
        $trad["booking"]["idn_type_id"] = "نوع الهوية";
        $trad["booking"]["idn"] = "رقم الهوية";
        $trad["booking"]["mobile"] = "الجوال";
        $trad["booking"]["traveler_group_type_id"] = "إختيار المسافرين من مجموعة";
        $trad["booking"]["traveler_group_type_id_tooltip"] = "يمكن للعميل أن ينشأ مجموعات للمسافرين لإعادة استخدامها في حجوزات لاحقة بدون اعادة ادخال بيانات المسافرين مرة أخرى";
        $trad["booking"]["group_num"] = "المجموعة";
        $trad["booking"]["travelers_nb"] = "عدد المسافرين";
        $trad["booking"]["travel"] = "معلومات الرحلة";
        $trad["booking"]["trips_html"] = "مسار الرحلة";
        $trad["booking"]["trips"] = "مسار الرحلة";
        $trad["booking"]["status"] = "حالة الحجز";
        $trad["booking"]["status.new"] = "غير مكتمل";
        $trad["booking"]["status.not_paid"] = "محجوز";
        $trad["booking"]["status.payment_ongoing"] = "جاري الدفع"; // تم الدفع ولكن لم يتم تأكيد الدفع بعد
        // إما أن العميل يزعم عملية الدفع عبر التحويل البنكي أو أن العميل دفع عبر الدفع الالكتروني ولكن لم يتم تأكيد الدفع بعد
        $trad["booking"]["status.paid"] = "الدفع مكتمل والحجز مؤكد"; // الدفع مكتمل والحجز مؤكد
        $trad["booking"]["status.confirmed"] = "الدفع جزئي والحجز مؤكد";

        $trad["booking"]["my_seats_booked"] = "المقاعد المحجوزة";

        $trad["booking"]["status_date"] = "تاريخ الحالة";

        $trad["booking"]["placeholder-traveler_group_type_id"] = "قم باختيار مجموعة المسافرين";

        $trad["booking"]["hotel1_id"] = "الفندق 1";
        $trad["booking"]["hotel2_id"] = "الفندق 2";
        $trad["booking"]["hotel3_id"] = "الفندق 3";
        $trad["booking"]["bus_to_hotel"] = "المركبة يوصل إلى الفندق";
        $trad["booking"]["bus_to_hotel.YES"] = "نعم ضروري";
        $trad["booking"]["bus_to_hotel.NO"] = "لا ليس ضروري";
        $trad["booking"]["bus_to_hotel.EUH"] = "بحسب توفر المقاعد";
        $trad["booking"]["busselect"] = "إختيار مركبة السفر";
        $trad["booking"]["bus_select_comment"] = "ملاحظات";


        $trad["booking"]["nb_beds"] = "عدد أسرّة النوم";
        $trad["booking"]["travel_bus1_id"] = "المركبة الأول";
        $trad["booking"]["travel_bus2_id"] = "المركبة الثاني";
        $trad["booking"]["travel_bus3_id"] = "المركبة الثالث";
        $trad["booking"]["customer_gender_id"] = "الجنس";
        $trad["booking"]["full_name"] = "عنوان الحجز";
        $trad["booking"]["email"] = "البريد الالكتروني";
        $trad["booking"]["crm_customer_id"] = "العميل (المسؤول عن الحجز)";
        $trad["booking"]["traveler_mfk"] = "اختيار من أسماء مسافرين سبق ادخالهم";
        $trad["booking"]["you_travel"] = "هل العميل هو أحد المسافرين ؟";
        $trad["booking"]["other_travelers"] = "سيتم إضافة مسافرين جدد للمجموعة";

        $trad["booking"]["rooms"] = "بيانات السكن";
        /* */
        $trad["booking"]["nb_room1"] = "كم سرير في غرفة مشتركة <i class=\"fa fa-bed\"></i>";
        $trad["booking"]["nb_room1_unit"] = "سرير  <i class=\"fa fa-bed\"></i>";
        $trad["booking"]["nb_room2"] = "عدد الغرف المستقلة سريرين <div class='hroom'> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i></div>";
        $trad["booking"]["nb_room2_unit"] = "غرفة كاملة";
        $trad["booking"]["nb_room3"] = "عدد الغرف المستقلة 3 أسرّة <div class='hroom'> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i></div>";
        $trad["booking"]["nb_room3_unit"] = "غرفة كاملة";
        $trad["booking"]["nb_room4"] = "عدد الغرف المستقلة 4 أسرّة <div class='hroom'> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i></div>";
        $trad["booking"]["nb_room4_unit"] = "غرفة كاملة";
        $trad["booking"]["nb_room5"] = "عدد الغرف المستقلة 5 أسرّة <div class='hroom'> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i></div>";
        $trad["booking"]["nb_room5_unit"] = "غرفة كاملة";
        $trad["booking"]["nb_room6"] = "عدد الأجنحة 6 أسرّة <div class='hroom'> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i> <i class=\"fa fa-bed\"></i></div>";
        $trad["booking"]["nb_room6_unit"] = "غرفة كاملة";
        /* */
        $trad["booking"]["seats_bus1"] = "إختيار المقاعد من المركبة 1";
        $trad["booking"]["seats_bus2"] = "إختيار المقاعد من المركبة 2";
        $trad["booking"]["seats_bus3"] = "إختيار المقاعد من المركبة 3";

        $trad["booking"]["div_seats_bus1"] = "قم بإختيار المقاعد من المركبة 1";
        $trad["booking"]["div_seats_bus2"] = "قم بإختيار المقاعد من المركبة 2";
        $trad["booking"]["div_seats_bus3"] = "قم بإختيار المقاعد من المركبة 3";

        $trad["booking"]["my_seats_bus1"] = "المقاعد التي تم اختيارها من المركبة 1";
        $trad["booking"]["my_seats_bus2"] = "المقاعد التي تم اختيارها  من المركبة 2";
        $trad["booking"]["my_seats_bus3"] = "المقاعد التي تم اختيارها  من المركبة 3";


        $trad["booking"]["gender1_id"] = "الجنس";
        $trad["booking"]["idn_type1_id"] = "نوع الهوية";
        $trad["booking"]["idn1"] = "رقم الهوية";
        $trad["booking"]["full_name1"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile1"] = "الجوال";
        $trad["booking"]["email1"] = "البريد الالكتروني";
        $trad["booking"]["traveler1_id"] = "المسافر 1";
        $trad["booking"]["gender2_id"] = "الجنس";
        $trad["booking"]["idn_type2_id"] = "نوع الهوية";
        $trad["booking"]["idn2"] = "رقم الهوية";
        $trad["booking"]["full_name2"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile2"] = "الجوال";
        $trad["booking"]["email2"] = "البريد الالكتروني";
        $trad["booking"]["traveler2_id"] = "المسافر 2";
        $trad["booking"]["gender3_id"] = "الجنس";
        $trad["booking"]["idn_type3_id"] = "نوع الهوية";
        $trad["booking"]["idn3"] = "رقم الهوية";
        $trad["booking"]["full_name3"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile3"] = "الجوال";
        $trad["booking"]["email3"] = "البريد الالكتروني";
        $trad["booking"]["traveler3_id"] = "المسافر 3";
        $trad["booking"]["gender4_id"] = "الجنس";
        $trad["booking"]["idn_type4_id"] = "نوع الهوية";
        $trad["booking"]["idn4"] = "رقم الهوية";
        $trad["booking"]["full_name4"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile4"] = "الجوال";
        $trad["booking"]["email4"] = "البريد الالكتروني";
        $trad["booking"]["traveler4_id"] = "المسافر 4";

        $trad["booking"]["paid"] = "تم السداد ؟";
        $trad["booking"]["paid.YES"] = "نعم كاملا";
        $trad["booking"]["paid.NO"] = "لا ليس بعد";
        $trad["booking"]["paid.EUH"] = "جزئيا";
        $trad["booking"]["paid_part"] = "الجزء المسدد";
        $trad["booking"]["payment_data"] = "معلومات السداد / الرقم المرجعي";
        $trad["booking"]["payment_mode_id"] = "طريقة السداد الالكتروني";
        $trad["booking"]["paid_amount"] = "المبلغ بصدد السداد";
        $trad["booking"]["discount"] = "خصم المندوب";
        $trad["booking"]["div_billing"] = "الفاتورة";
        $trad["booking"]["confirmed"] = "تم استلام المبلغ وتأكيد الحجز";

        $trad["booking"]["capproval"] = "الموافقة على الشروط والأحكام";
        $trad["booking"]["capproval.YES"] = "أوافق على الشروط";
        $trad["booking"]["capproval.FIELD_MANDATORY"] = "لا بد أن توافق على جميع الشروط بعد قراءتها بتمعن للمتابعة";

        $trad["booking"]["gender5_id"] = "الجنس";
        $trad["booking"]["idn_type5_id"] = "نوع الهوية";
        $trad["booking"]["idn5"] = "رقم الهوية";
        $trad["booking"]["full_name5"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile5"] = "الجوال";
        $trad["booking"]["email5"] = "البريد الالكتروني";
        $trad["booking"]["traveler5_id"] = "المسافر 5";
        $trad["booking"]["gender6_id"] = "الجنس";
        $trad["booking"]["idn_type6_id"] = "نوع الهوية";
        $trad["booking"]["idn6"] = "رقم الهوية";
        $trad["booking"]["full_name6"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile6"] = "الجوال";
        $trad["booking"]["email6"] = "البريد الالكتروني";
        $trad["booking"]["traveler6_id"] = "المسافر 6";
        $trad["booking"]["gender7_id"] = "الجنس";
        $trad["booking"]["idn_type7_id"] = "نوع الهوية";
        $trad["booking"]["idn7"] = "رقم الهوية";
        $trad["booking"]["full_name7"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile7"] = "الجوال";
        $trad["booking"]["email7"] = "البريد الالكتروني";
        $trad["booking"]["traveler7_id"] = "المسافر 7";
        $trad["booking"]["gender8_id"] = "الجنس";
        $trad["booking"]["idn_type8_id"] = "نوع الهوية";
        $trad["booking"]["idn8"] = "رقم الهوية";
        $trad["booking"]["full_name8"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile8"] = "الجوال";
        $trad["booking"]["email8"] = "البريد الالكتروني";
        $trad["booking"]["traveler8_id"] = "المسافر 8";
        $trad["booking"]["gender9_id"] = "الجنس";
        $trad["booking"]["idn_type9_id"] = "نوع الهوية";
        $trad["booking"]["idn9"] = "رقم الهوية";
        $trad["booking"]["full_name9"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile9"] = "الجوال";
        $trad["booking"]["email9"] = "البريد الالكتروني";
        $trad["booking"]["traveler9_id"] = "المسافر 9";
        $trad["booking"]["gender10_id"] = "الجنس";
        $trad["booking"]["idn_type10_id"] = "نوع الهوية";
        $trad["booking"]["idn10"] = "رقم الهوية";
        $trad["booking"]["full_name10"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile10"] = "الجوال";
        $trad["booking"]["email10"] = "البريد الالكتروني";
        $trad["booking"]["traveler10_id"] = "المسافر 10";
        $trad["booking"]["gender11_id"] = "الجنس";
        $trad["booking"]["idn_type11_id"] = "نوع الهوية";
        $trad["booking"]["idn11"] = "رقم الهوية";
        $trad["booking"]["full_name11"] = "الاسم الكامل للمسافر";
        $trad["booking"]["mobile11"] = "الجوال";
        $trad["booking"]["email11"] = "البريد الالكتروني";
        $trad["booking"]["traveler11_id"] = "المسافر 11";
        $trad["booking"]["travelers"] = "بيانات المسافرين";
        $trad["booking"]["seats_nb"] = "عدد المقاعد المحجوزة";
        $trad["booking"]["seats_fx_nb"] = "عدد المقاعد للعوائل/النساء";
        $trad["booking"]["customer"] = "تتمة بيانات العميل";
        $trad["booking"]["customer_data"] = "بيانات العميل";
        $trad["booking"]["customer_data2"] = "بيانات العميل";
        $trad["booking"]["conditions"] = "الشروط والأحكام";
        $trad["booking"]["full_residence"] = "يوجد سكن؟";
        $trad["booking"]["photoGalery"] = "صور المركبة";

        $trad["booking"]["trip1_room_mfk"] = "الغرف في المدينة 1";
        $trad["booking"]["trip2_room_mfk"] = "الغرف في المدينة 2";
        $trad["booking"]["trip3_room_mfk"] = "الغرف في المدينة 3";


        $trad["booking"]["traveler_type_id"] = "نوع المقاعد";
        $trad["booking"]["payment_infos"] = "معلومات السداد";

        $trad["booking"]["step1"] = "الرحلة";
        $trad["booking"]["step2"] = "العميل";
        $trad["booking"]["step3"] = "بيانات الحجز";
        $trad["booking"]["step4"] = "خيارات السكن";
        $trad["booking"]["step5"] = "اختيار المسافرين";
        $trad["booking"]["step6"] = "اختيار المقاعد";
        $trad["booking"]["step7"] = "اختيار الغرف";
        $trad["booking"]["step8"] = "السداد";
        $trad["booking"]["step9"] = "بيانات المسافرين";
        $trad["booking"]["step10"] = "بيانات المسافرين (2)";
        $trad["booking"]["step11"] = "بيانات المسافرين (3)";
        $trad["booking"]["step12"] = "الغرف";
        $trad["booking"]["step13"] = "حالة الحجز والسداد";
        $trad["booking"]["step14"] = "الشروط";


        $trad["booking"]["roomDayList"] = "الغرف المحجوزة";


        $trad["booking"]["travel_nums"] = "ماذا تريد أن تحجز؟";
        $trad["booking"]["hotels"] = "الفنادق";
        $trad["booking"]["ptravelers"] = "المسافرون";
        $trad["booking"]["atravelers"] = "أعداد المسافرين والمقاعد والسراير";

        $trad["booking"]["trav1"] = "المسافر 1";
        $trad["booking"]["trav2"] = "المسافر 2";
        $trad["booking"]["trav3"] = "المسافر 3";
        $trad["booking"]["trav4"] = "المسافر 4";
        $trad["booking"]["trav5"] = "المسافر 5";
        $trad["booking"]["trav6"] = "المسافر 6";
        $trad["booking"]["trav7"] = "المسافر 7";
        $trad["booking"]["trav8"] = "المسافر 8";
        $trad["booking"]["trav9"] = "المسافر 9";
        $trad["booking"]["trav10"] = "المسافر 10";
        $trad["booking"]["trav11"] = "المسافر 11";


        $trad["booking"]["trip1_option"] = "خيار السكن في المدينة 1";
        $trad["booking"]["trip2_option"] = "خيار السكن في المدينة 2";
        $trad["booking"]["trip3_option"] = "خيار السكن في المدينة 3";
        return $trad;
    }

    public static function getInstance()
    {
        if (false) return new BookingEnTranslator();
        return new Booking();
    }
}
