<?php
$direct_dir_name = $file_dir_name = dirname(__FILE__);
include("$file_dir_name/btb_start.php");

$objme = AfwSession::getUserConnected();
if ($objme) {
    // list($nb_i, $nb_u) = WorkBranch::loadAllFromHrm();
    // AfwSession::pushInformation("$nb_i work branch inserted, $nb_u work branch updated");
    $direct_page = "work.php";
    $direct_page_path = dirname(__FILE__);
    CmsMainPage::echoDirectPage($MODULE, $direct_page, $direct_page_path);
} else {
}
