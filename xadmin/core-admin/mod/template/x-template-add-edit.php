<script language="javascript" type="text/javascript" src="<?php echo mxGetUrl($TPL->modUrl . 'x-template.inc.js'); ?>"></script>
<style>
    ul.tbl-form strong {
        background-color: #dadada;
        padding: 7px;
        width: 100%;
        float: left;
    }

    ul.tbl-form li em {
        display: block;
        width: auto;
        height: auto;
        position: absolute;
        top: -7px;
        right: 10px;
    }

    ul.tbl-form li textarea {
        height: 74px;
    }

    body.dark ul.tbl-form strong {
        background-color: #4a4949;
    }

    ul.toggle,
    ul.toggle li,
    ul.toggle li div.mod-items {
        float: left;
        width: 100%;
    }

    ul.toggle li div.mod-items {
        display: none;
    }

    ul.toggle li:first-child div.mod-items {
        display: block;
    }

    ul.toggle li {
        margin-bottom: 6px;
    }

    ul.toggle li h3 {
        padding-left: 10px;
        color: #ffffff;
        font-size: 1.3rem;
        line-height: 30px;
        background-color: #909090;
        font-weight: 500;
        min-height: 30px;
        text-transform: uppercase;
        cursor: pointer;
    }
</style>
<div class="wrap-right">
    <?php echo getPageNav('', '<a href="#" class="fa-save btn" rel="frmAddEdit"> SAVE TEMPLATE SETTING</a>', array("update", "add", "list", "trash")); ?>
    <form class="wrap-data" auto="false" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form">
            <ul class="toggle">
                <?php
                $arrModType = array(0 => "Dynamic", 1 => "Static");
                $arrTables = array();
                $arrModType = array(0 => "Dynamic", 1 => "Static");
                $arrTables = array();
                $arrTbl = mxGetAllTables();
                foreach ($arrTbl as $tName) {
                    $tName = str_replace("mx_", "", $tName);
                    if (strpos($tName, 'x_') === false) {
                        $arrTables["$tName"] = $tName;
                    }
                }
                
                if ($dir = @opendir(SITEPATH)) {
                    while (false !== ($modDir = readdir($dir))) {
                        if (is_dir(SITEPATH . "/" . $modDir) && startsWith("mod", $modDir)) {
                            //$arrseoUris = getArrayMods(SITEPATH . "/mod");
                            $arrseoUris = getArrayMods($modDir);
                            //echo "<br>".$modDir;
                            //print_r($arrseoUris);
                            ksort($arrseoUris);
                            $arrD = array();
                            $DB->types = "is";
                            $DB->vals = array(1, $modDir);
                            $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND modDir=? ORDER BY xOrder ASC";
                            $DB->dbRows();
                            if ($DB->numRows > 0) {
                                foreach ($DB->rows as $d) {
                                    $arrD[$d["seoUri"]] = $d;
                                }
                            }
                            //print_r($arrD);
                ?>
                            <li>
                                <h3>MODULE DIRECTORY: <?php echo $modDir; ?></h3>
                                <div class="mod-items">
                                    <table class="tbl-list no-resp" border="0" cellspacing="0" cellpadding="8" width="100%">
                                        <!-- <thead>
                                        <tr>
                                            <th colspan="5" align="left">MODULE DIRECTORY: <?php echo $modDir; ?></th>
                                        </tr>
                                    </thead> -->
                                        <tbody>
                                            <?php
                                            $k = 0;
                                            foreach ($arrseoUris as $seoUri => $type) { ?>
                                                <?php
                                                $D = array(
                                                    "tblMaster" => "",
                                                    "tblDetail" => "",
                                                    "titleMaster" => "",
                                                    "titleDetail" => "",
                                                    "pkMaster" => "",
                                                    "pkDetail" => "",
                                                    "templateID" => 0,
                                                    "tplFileCol" => "",
                                                    "modType" => null,
                                                    "metaKey" => "",
                                                    "metaKeyD" => "",
                                                    "xOrder" => ""
                                                );
                                                $arrFieldM = array();
                                                $arrFieldD = array();

                                                if (isset($arrD[$seoUri]) && count($arrD[$seoUri]) > 0) {
                                                    $D = $arrD[$seoUri];
                                                    if (isset($D["tblMaster"]) && $D["tblMaster"] != "") {
                                                        $arrFieldM = getTableFields($DB->pre . $D["tblMaster"]);
                                                    }

                                                    if (isset($D["tblDetail"]) && $D["tblDetail"] != "") {
                                                        $arrFieldD = getTableFields($DB->pre . $D["tblDetail"]);
                                                    }
                                                }

                                                $hideD = "";
                                                $hideS = "";
                                                $readOnly = "";
                                                if (isset($D["modType"]) && $D["modType"] == 0) {
                                                    $hideS = ' style="display: none;"';
                                                } else {
                                                    $readOnly = ' readonly="readonly"';
                                                    $hideD = ' style="display: none;"';
                                                }

                                                if (!isset($D["metaKey"]) || trim($D["metaKey"]) == "") {
                                                    $D["metaKey"] = $modDir . "/" . $seoUri;
                                                }

                                                if (!isset($D["metaKeyD"]) || trim($D["metaKeyD"]) == "") {
                                                    if (isset($D["tblDetail"]) && trim($D["tblDetail"]) != "") {
                                                        $D["metaKeyD"] = $D["tblDetail"];
                                                    }
                                                }
                                                ?>
                                                <tr>
                                                    <td nowrap="nowrap" width="60">
                                                        <input class="xOrder" type="text" name="xOrder[<?php echo $modDir; ?>][<?php echo $k; ?>]" value="<?php echo $D['xOrder']; ?>" placeholder="Priority" />
                                                        <input type="hidden" name="templateID[<?php echo $modDir; ?>][<?php echo $k; ?>]" value="<?php echo $D['templateID']; ?>" />
                                                        <input class="seoUri" type="text" name="seoUri[<?php echo $modDir; ?>][<?php echo $k; ?>]" value="<?php echo $seoUri; ?>" />
                                                    </td>
                                                    <td align="left">
                                                        <ul class="tbl-form">
                                                            <li class="c2"><strong class="modSeoUri"><?php echo $modDir . "/" . $seoUri; ?></strong></li>
                                                            <li class="c4">
                                                                <div class="select-box">
                                                                    <select class="modType" name="modType[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="modType_<?php echo $k; ?>" title="MODULE TYPE" xtype="select">
                                                                        <?php echo getArrayDD($arrModType, $D["modType"]); ?>
                                                                    </select>
                                                                </div><em>*</em>
                                                            </li>
                                                            <li class="c4">
                                                                <input class="metaKey" type="text" name="metaKey[<?php echo $modDir; ?>][<?php echo $k; ?>]" value="<?php echo $D['metaKey']; ?>" title="META KEY" placeholder="META KEY" <?php echo $readOnly; ?> />
                                                                <em>*</em>
                                                            </li>
                                                        </ul>

                                                        <ul class="tbl-form dynamic" <?php echo $hideD; ?>>
                                                            <li class="c4">
                                                                <div class="select-box">
                                                                    <select class="tblMaster" name="tblMaster[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="tblMaster<?php echo $k; ?>" title="TABLE LANDING PAGE" xtype="select">
                                                                        <option value="" class="default">--TABLE LANDING PAGE--</option>
                                                                        <?php echo getArrayDD($arrTables, $D["tblMaster"]); ?>
                                                                    </select>
                                                                </div><em>*</em>
                                                            </li>
                                                            <li class="c4">
                                                                <div class="select-box">
                                                                    <select class="pkMaster" name="pkMaster[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="pkMaster<?php echo $k; ?>" title="PRIMARY KEY LANDING PAGE" xtype="select">
                                                                        <option value="" class="default">--PRIMARY KEY LANDING PAGE--</option>
                                                                        <?php echo getArrayDD($arrFieldM, $D["pkMaster"]); ?>
                                                                    </select>
                                                                </div><em>*</em>
                                                            </li>
                                                            <li class="c4">
                                                                <div class="select-box">
                                                                    <select class="titleMaster" name="titleMaster[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="titleMaster<?php echo $k; ?>" title="TITLE COLUMN LANDING PAGE" xtype="select">
                                                                        <option value="" class="default">--TITLE COLUMN LANDING PAGE--</option>
                                                                        <?php echo getArrayDD($arrFieldM, $D["titleMaster"]); ?>
                                                                    </select>
                                                                </div>
                                                            </li>
                                                            <li class="c4">
                                                                <div class="select-box">
                                                                    <select class="tplFileCol" name="tplFileCol[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="tplFileCol<?php echo $k; ?>" title="TPL FILE COLUMN LANDING PAGE" xtype="select">
                                                                        <option value="" class="default">--TPL FILE COLUMN LANDING PAGE--</option>
                                                                        <?php echo getArrayDD($arrFieldM, $D["tplFileCol"]); ?>
                                                                    </select>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                        <ul class="tbl-form static" <?php echo $hideS; ?>>
                                                            <?php $arrM = mxGetMetaArray($D["metaKey"]); ?>
                                                            <li class="c3">
                                                                <input class="metaTitle" type="text" name="metaTitle[<?php echo $modDir; ?>][<?php echo $k; ?>]" value="<?php echo $arrM['metaTitle']; ?>" title="META TITLE LANDING PAGE" placeholder="META TITLE LANDING PAGE" />
                                                                <em>*</em>
                                                            </li>
                                                            <li class="c3">
                                                                <textarea class="metaKeyword" name="metaKeyword[<?php echo $modDir; ?>][<?php echo $k; ?>]" rows="3" title="META KEYWORD LANDING PAGE" placeholder="META KEYWORD LANDING PAGE"><?php echo $arrM['metaKeyword']; ?></textarea>
                                                            </li>
                                                            <li class="c3">
                                                                <textarea class="metaDesc" name="metaDesc[<?php echo $modDir; ?>][<?php echo $k; ?>]" rows="3" title="META DESCRIPTION LANDING PAGE" placeholder="META DESCRIPTION LANDING PAGE"><?php echo $arrM['metaDesc']; ?></textarea>
                                                            </li>
                                                        </ul>
                                                        <ul class="tbl-form">
                                                            <?php if ($type == 0) { ?>
                                                                <li class="c4">
                                                                    <div class="select-box">
                                                                        <select class="tblDetail" name="tblDetail[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="tblDetail<?php echo $k; ?>" title="TABLE DETAIL PAGE" xtype="select">
                                                                            <option value="" class="default">--TABLE DETAIL PAGE--</option>
                                                                            <?php echo getArrayDD($arrTables, $D["tblDetail"]); ?>
                                                                        </select>
                                                                    </div>
                                                                </li>
                                                                <li class="c4">
                                                                    <div class="select-box">
                                                                        <select class="pkDetail" name="pkDetail[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="pkDetail<?php echo $k; ?>" title="PRIMARY KEY DETAIL PAGE" xtype="select">
                                                                            <option value="" class="default">--PRIMARY KEY DETAIL PAGE--</option>
                                                                            <?php echo getArrayDD($arrFieldD, $D["pkDetail"]); ?>
                                                                        </select>
                                                                    </div>
                                                                </li>
                                                                <li class="c4">
                                                                    <div class="select-box">
                                                                        <select class="titleDetail" name="titleDetail[<?php echo $modDir; ?>][<?php echo $k; ?>]" id="titleDetail<?php echo $k; ?>" title="TITLE COLUMN DETAIL PAGE" xtype="select">
                                                                            <option value="" class="default">--TITLE COLUMN DETAIL PAGE--</option>
                                                                            <?php echo getArrayDD($arrFieldD, $D["titleDetail"]); ?>
                                                                        </select>
                                                                    </div>
                                                                </li>
                                                                <li class="c4">
                                                                    <input class="metaKeyD" type="text" name="metaKeyD[<?php echo $modDir; ?>][<?php echo $k; ?>]" value="<?php echo $D['metaKeyD']; ?>" title="META KEY DETAIL PAGE" placeholder="META KEY DETAIL PAGE" />
                                                                    <em>*</em>
                                                                </li>
                                                            <?php } ?>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            <?php
                                                $k++;
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                <?php
                        }
                    }
                    closedir($dir);
                }
                ?>
            </ul>
        </div>
        <input type="hidden" name="xAction" id="xAction" value="addTemplate" />
        <input type="hidden" name="modName" value="<?php echo $TPL->modName; ?>" />
        <input type="hidden" name="pageType" value="<?php echo $TPL->pageType; ?>" />
    </form>
</div>