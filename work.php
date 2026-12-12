<?php
$file_dir_name = dirname(__FILE__);
$sub_org_icon = "bus";
$extended_orgunit_class = "WorkBranch";
$extended_orgunit_module = "btb";
$wbObj = WorkBranch::getCurrentMainBranch();
$org = $wbObj->getVal("orgunit_id");
include("$file_dir_name/../hrm/org.php");

echo $out_scr;
