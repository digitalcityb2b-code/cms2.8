<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
error_reporting(E_ALL ^ E_WARNING ^ E_DEPRECATED ^ E_NOTICE);

session_start();
define('VERSION', '2.8');
define('MXCON', 'DEV'); //For client server deployment make it LIVE and add config in default
switch (MXCON) {
    case "MX":
        if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/mx.conf")) {
            eval(file_get_contents($_SERVER["DOCUMENT_ROOT"] . "/mx.conf"));
        }
        $FOLDER = '/cms2.8';
        $DBHOST = 'localhost';
        $DBNAME = $MXDBPRE . 'cms_2_8';
        break;
    case "DEV":
        $FOLDER = '/cms2.8';
        $MXDBPRE = '';
        $DBHOST = 'localhost:8889';
        $DBNAME = 'dev_cms_2_8';
        $DBUSER = 'root';
        $DBPASS = 'root';
    default:
        $FOLDER = '/cms2.8';
        $MXDBPRE = '';
        $DBHOST = 'localhost:8889';
        $DBNAME = 'dev_cms_2_8';
        $DBUSER = 'root';
        $DBPASS = 'root';
}

/****************************************PLEASE DONOT EDIT LINES BELOW*******************************************/

if (!isset($MXDBPRE) || $MXDBPRE == "")
    $MXDBPRE = "_live";

if ($_SERVER['HTTP_HOST'])
    $DOMAIN = $_SERVER['HTTP_HOST'];
else
    $DOMAIN = $_SERVER['SERVER_NAME'];

function isSSL()
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') {
        return true;
    }
    if (isset($_SERVER['SERVER_PORT']) && ('443' == $_SERVER['SERVER_PORT'])) {
        return true;
    }
    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && ('https' == strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']))) {
        return true;
    }
    return false;
}

if (isSSL())
    $SERV = "https";
else
    $SERV = "http";

define("SITEURL", $SERV . "://$DOMAIN" . $FOLDER);

//=====XADMIN IN URL=========
define("ADMINDIR", "xadmin"); // for changing admin dir change this value here and from .htaccess,filebrowser.php,robots.txt
define("SITEDIR", "xsite"); // for changing admin dir change this value here and from .htaccess ,robots.txt
define("UPLOADDIR", "uploads");
define("COREDIR", "core"); //for changing admin dir change this value here and from .htaccess ,robots.txt
define("LIBDIR", "lib");
define("ROOTPATH", $_SERVER["DOCUMENT_ROOT"] . $FOLDER);
define("SITEPATH", ROOTPATH . "/" . SITEDIR);
define("ADMINPATH", ROOTPATH . "/" . ADMINDIR);
define("ADMINURL", SITEURL . "/" . ADMINDIR);
define("ABSLIBPATH", $_SERVER["DOCUMENT_ROOT"] . $FOLDER . "/");
//define("SITEPATH", $_SERVER["DOCUMENT_ROOT"] . $FOLDER);
//define("ADMINURL", SITEURL);

define("UPLOADPATH", ROOTPATH . "/" . UPLOADDIR);
define("UPLOADURL", SITEURL . "/" . UPLOADDIR);
define("COREURL", SITEURL . "/" . COREDIR);

// include_once("lib/mobile-detect.php");
// $detect = new Mobile_Detect;
// if ((isset($detect) && $detect->isMobile()) || (isset($_GET['mobile']) && $_GET['mobile'] == 1)) {
//     define('ISMOBILE', 1);
// } else {
//     define('ISMOBILE', 0);
// }