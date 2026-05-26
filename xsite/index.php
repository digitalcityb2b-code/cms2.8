<?php
require_once("../core/core.inc.php");
require_once("core-site/tpl.class.inc.php");
require_once("core-site/common.inc.php");
require_once("../".COREDIR."/form.inc.php");
require_once("../".COREDIR."/validate.inc.php");
require_once("inc/site.inc.php");

$MXOFFSET = 0;
if (isset($_REQUEST["offset"]))
    $MXOFFSET = intval($_REQUEST["offset"]);

if (isset($MXSETTINGS["MULTILINGUAL"]) && $MXSETTINGS["MULTILINGUAL"] == 1) {
    $MXLANGS = getLanguages();
}

$TPL = new manageTemplate();
$TPL->setTemplate();

if ($TPL->pageType == "404") {
    http_response_code(404);
}
if ($TPL->tplInc)
    require_once($TPL->tplInc);
require_once($TPL->modDir."/header.php");
require_once($TPL->tplFile);
require_once($TPL->modDir."/footer.php");
if (isset($DB->con))
    $DB->con->close();
