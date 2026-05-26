<?php
//echo "#####".(__DIR__);
require_once((__DIR__) . "/../config.inc.php");
require_once((__DIR__) . "/db.inc.php");
$DB = new mxDb($DBHOST, $DBUSER, $DBPASS, $DBNAME);
require_once((__DIR__) . "/formating.inc.php");
require_once((__DIR__) . "/common.inc.php");
require_once((__DIR__) . "/file.inc.php");
$MXSETTINGSJ = array();
$MXSETTINGS = getSetting();
$parentLIDG = isset($_REQUEST['parentLID']) ? $_REQUEST['parentLID'] : 0;
define("PARENTLID", intval($parentLIDG));
if (isset($MXSETTINGS["TIMEZONE"]) && $MXSETTINGS["TIMEZONE"] !== "") {
    date_default_timezone_set($MXSETTINGS["TIMEZONE"]);
}
$MXLANGS = array();
$MXNOTRASHID = array();
