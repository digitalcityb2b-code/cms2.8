<?php
require_once("core.inc.php");
header("Content-Type:text/plain");
if(MXCON == "LIVE"){
    echo $MXSETTINGS["ROBOTSL"];
} else {
    echo $MXSETTINGS["ROBOTSD"];
}
?>