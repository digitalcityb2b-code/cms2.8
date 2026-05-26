<style>
    ul.tbl-ignore {
        max-height: 240px;
        overflow-y: auto;
    }

    div.show-color {
        height: 25px;
        width: calc(100% - 15px);
        background-color: #e64446;
        position: absolute;
        right: 13px;
        bottom: -32px;
    }
</style>
<?php
$D = $MXSETTINGS;
$optMenuWhere = array("sql" => "menuType = ?", "types" => "i", "vals" => array("0"));
$optDefaultPage = getTableDD($DB->pre . "x_admin_menu", "seoUri", "menuTitle", $D["DEFAULTPAGE"], $optMenuWhere);
$optTimeZone = getArrayDD(generatTtimezoneList(), $D["TIMEZONE"]);
$optLanguage = getTableDD($DB->pre . "x_language", "langPrefix", "langName", $D["LANGDEFAULT"]);

$strBtn = "";
$strBtnDelLog = "";
if ($_SESSION["MX"]["MXID"] == "SUPER") {
    $strBtn = '<a href="#" class="fa-reset btn d"> RESET DEFAULT</a>';
    $strBtnDelLog = '<a href="#" class="btn fa-trash-o c"> DELETE</a> ';
}

$arrTables = mxGetAllTables();
unset($arrTables['mx_x_log_action']);
unset($arrTables['mx_x_log_request']);

$arrGeneral = array(
    array("type" => "text", "name" => "PAGETITLE", "value" => $D["PAGETITLE"], "title" => "Page Title", "validate" => "required"),
    array("type" => "select", "name" => "DEFAULTPAGE", "value" => $optDefaultPage, "title" => "Landing Page", "validate" => "required"),
    array("type" => "file", "name" => "FAVICON", "value" => array($D["FAVICON"], $D["FAVICON"]), "title" => "Favicon", "validate" => "required", "params" => array("EXT" => "png"), "info" => '<span class="info">PNG 20px X 20px</span>'),
    array("type" => "file", "name" => "LOADERIMAGE", "value" => array($D["LOADERIMAGE"], $D["LOADERIMAGE"]), "title" => "Preloader", "validate" => "required", "params" => array("EXT" => "png"), "info" => '<span class="info">PNG 300px X 300px</span>'),
);

$arrTheme = array(
    array("type" => "file", "name" => "LOGOLIGHT", "value" => array($D["LOGOLIGHT"], $D["LOGOLIGHT"]), "title" => "Logo Light", "validate" => "required", "params" => array("EXT" => "png"), "info" => '<span class="info">PNG 460px X 200px</span>', "attrp" => ' class="c2"'),
    array("type" => "text", "name" => "COLORLIGHT", "value" => $D["COLORLIGHT"], "title" => "Color Light", "validate" => "required", "info" => '<span class="info">E.g. (e64446)</span> <div class="show-color"></div>', "attrp" => ' class="c2"', "class" => "txt-color"),
    array("type" => "file", "name" => "LOGOMODERATE", "value" => array($D["LOGOMODERATE"], $D["LOGOMODERATE"]), "title" => "Logo Moderate", "validate" => "required", "params" => array("EXT" => "png"), "info" => '<span class="info">PNG 460px X 200px</span>', "attrp" => ' class="c2"'),
    array("type" => "text", "name" => "COLORMODERATE", "value" => $D["COLORMODERATE"], "title" => "Color Moderate", "validate" => "required", "info" => '<span class="info">E.g. (e64446) <div class="show-color"></div></span>', "attrp" => ' class="c2"', "class" => "txt-color"),
    array("type" => "file", "name" => "LOGODARK", "value" => array($D["LOGODARK"], $D["LOGODARK"]), "title" => "Logo Dark", "validate" => "required", "params" => array("EXT" => "png"), "info" => '<span class="info">PNG 460px X 200px</span>', "attrp" => ' class="c2"'),
    array("type" => "text", "name" => "COLORDARK", "value" => $D["COLORDARK"], "title" => "Color Dark", "validate" => "required", "info" => '<span class="info">E.g. (e64446) <div class="show-color"></div></span>', "attrp" => ' class="c2"', "class" => "txt-color"),
);

$arrLog = array(
    array("type" => "checkbox", "name" => "LOGIGNORETBL", "value" => array($arrTables, explode(",", $D["LOGIGNORETBL"])), "title" => "Ignore Log Action Table", "info" => '&nbsp;&nbsp;&nbsp;&nbsp;<i class="chk"><input type="checkbox" value="1" class="ignore-all"><em></em></i> IGNORE ALL', "class" => "c3 small tbl-ignore"),
    array("type" => "text", "name" => "LOGREQUESTDAYS", "value" => $D["LOGREQUESTDAYS"], "title" => "LOG REQUEST DAYS", "validate" => "required,number", "info" => '<span class="info">0 to stop</span>', "attrp" => ' class="c3"'),
    array("type" => "text", "name" => "LOGACTIONDAYS", "value" => $D["LOGACTIONDAYS"], "title" => "Log Action DAYS", "validate" => "required", "default" => false, "info" => '<span class="info">0 to stop</span>', "attrp" => ' class="c3"'),
    array("type" => "mxstring", "value" => $strBtnDelLog . '<a href="#" class="btn fa-reset o"> OPTIMIZE</a>', "attrp" => ' class="c3"')

);

$arrFiles = array(
    array("type" => "text", "name" => "FILEIMAGE", "value" => $D["FILEIMAGE"], "title" => "File Types", "validate" => "required", "info" => '<span class="info">Eg. jpg|png</span>'),
    array("type" => "text", "name" => "MAXFILES", "value" => $D["MAXFILES"], "title" => "Max No of Files", "validate" => "required,number", "attrp" => ' class="c2"'),
    array("type" => "text", "name" => "MAXSIZE", "value" => $D["MAXSIZE"], "title" => "Max Size in MB", "validate" => "required,number", "attrp" => ' class="c2"')
);

$arrOther = array(
    array("type" => "checkbox", "name" => "MULTILINGUAL", "value" => $D["MULTILINGUAL"], "title" => "Multilingual"),
    array("type" => "select", "name" => "LANGDEFAULT", "value" => $optLanguage, "title" => "Site Language", "validate" => "required", "default" => false),
    array("type" => "mxstring", "value" => '<a href="#" class="btn fa-reset j"> RESET JS KEY</a> <input type="hidden" name="JSKEY" id="JSKEY" value="' . $D["JSKEY"] . '" /><span class="info jskey"> JS KEY: ' . $D["JSKEY"] . '</span>', "attrp" => ' class="c1"')
);

$arrDateTime = array(
    array("type" => "select", "name" => "TIMEZONE", "value" => $optTimeZone, "title" => "Time Zone", "validate" => "required"),
    array("type" => "text", "name" => "DATEFORMAT", "value" => $D["DATEFORMAT"], "title" => "Date Format", "validate" => "required", "attrp" => ' class="c2"'),
    array("type" => "text", "name" => "TIMEFORMAT", "value" => $D["TIMEFORMAT"], "title" => "Time Format", "validate" => "required", "attrp" => ' class="c2"'),
);

$arrRobots = array(
    array("type" => "textarea", "name" => "ROBOTSD", "value" => $D["ROBOTSD"], "title" => "Robots.txt DEV,DEMO", "validate" => "required", "attrp" => ' class="c2"', "attr" => ' style="height:160px;"'),
    array("type" => "textarea", "name" => "ROBOTSL", "value" => $D["ROBOTSL"], "title" => "Robots.txt LIVE", "validate" => "required", "attrp" => ' class="c2"', "attr" => ' style="height:160px;"')
);

$MXFRM = new mxForm();
?>
<div class="wrap-right">
    <?php echo getPageNav('', $strBtn, array("add", "list", "trash")); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form f20">
            <h2 class="form-head">ADMIN GENERAL SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrGeneral); ?>
            </ul>
        </div>
        <div class="wrap-form f30">
            <h2 class="form-head">ADMIN THEME SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrTheme); ?>
            </ul>
        </div>
        <div class="wrap-form f50">
            <h2 class="form-head">LOG SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrLog); ?>
            </ul>
        </div>
        <div class="wrap-form f20">
            <h2 class="form-head">DATE/TIME SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrDateTime); ?>
            </ul>
        </div>
        <div class="wrap-form f20">
            <h2 class="form-head">FILE SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFiles); ?>
            </ul>
        </div>
        <div class="wrap-form f20">
            <h2 class="form-head">OTHER SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrOther); ?>
            </ul>
        </div>
        <div class="wrap-form f40">
            <h2 class="form-head">ROBOTS SETTING</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrRobots); ?>
            </ul>
        </div>
        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>
<script language="javascript" type="text/javascript">
    $(document).ready(function(e) {
        <?php if ($_SESSION["MX"]["MXID"] == "SUPER") { ?>
            $("a.fa-reset.d").click(function() {
                showMxLoader();
                $.mxajax({
                    url: MODINCURL,
                    type: "POST",
                    data: {
                        xAction: "restoreSettings"
                    },
                    dataType: "json",
                }).then(function(result) {
                    hideMxLoader();
                    window.location.reload();
                });
                return false;
            });

            $("a.fa-trash-o.c").on("click", function() {
                $mxpopupsetting = $.mxconfirm({
                    top: "-20%",
                    auto: false,
                    time: 2000,
                    title: "Warning",
                    msg: "Are you sure you want delete all logs.<br><br>Deleted logs and cannot be recovered",
                    buttons: {
                        "ok": {
                            "action": function() {
                                $mxpopupsetting.hidemxdialog();
                                showMxLoader();
                                $.mxajax({
                                    url: MODINCURL,
                                    type: "POST",
                                    data: {
                                        xAction: "deleteLog"
                                    },
                                    dataType: "json",
                                }).then(function(result) {
                                    hideMxLoader(result.msg);
                                });
                            }
                        },
                        "Cancel": {
                            "action": function() {
                                $mxpopupsetting.hidemxdialog();
                            }
                        }
                    }
                });
                return false;
            });
        <?php } ?>

        $("a.fa-reset.j").click(function() {
            showMxLoader();
            $.mxajax({
                url: MODINCURL,
                type: "POST",
                data: {
                    xAction: "resetJs"
                },
                dataType: "json",
            }).then(function(data) {
                hideMxLoader("JS Key updated...");
                if (typeof(data) !== undefined) {
                    var json = $.parseJSON(data);
                    if (typeof(json.data) !== "undefined") {
                        $("span.jskey").text(json.data.jskey)
                        $("input#JSKEY").val(json.data.jskey);
                    }
                }
            });
            return false;
        });

        $(".txt-color").on("change keyup focusout", function() {
            var color = $(this).val();
            if ($.trim(color) != "") {
                $(this).parent().find(".show-color").css('background-color', '#' + color);
            }
        })
        $(".txt-color").trigger("change");

        $("input.ignore-all").on("click", function() {
            var status = $(this).prop('checked');
            $("ul.tbl-ignore").find("input:checkbox").prop('checked', status);
        });

        $("a.fa-reset.o").on("click", function() {
            showMxLoader();
            $.mxajax({
                url: MODINCURL,
                type: "POST",
                data: {
                    xAction: "optimizeLog"
                },
                dataType: "json",
            }).then(function(result) {
                hideMxLoader(result.msg);
            });
            return false;
        });
    });
</script>