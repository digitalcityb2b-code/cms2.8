<?php

// ALL XTYPES = "text","password","textarea","select","editor","date", "time", "dateTime","captcha","autocomplete","file","radio","checkbox"
class mxForm
{

    var $validate;
    var $where;

    public function __construct()
    {
        $this->validate = array();
        $this->incJs = array();
        $this->errMsg = array();
        $this->where = "";
        $this->param = "";
        $this->strCommon = "";
        $this->meta = true;
        $this->formType = "";
        $this->xAction = "";
        $this->types = "";
        $this->vals = array();
        $this->skip = array();
    }

    private function mxFormJs($eleType = "")
    {
        $arrJsSet = array(
            "date" => array("ui", "dt"),
            "time" => array("ui", "dt"),
            "datetime" => array("ui", "dt"),
            "autocomplete" => array("ui", "ac"),
            "editor" => array("ck"),
            "file" => array("ui", "fl")
        );

        $arrJs = array(
            'ck' => '<script src="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/ckeditor/ckeditor.js') . '" type="text/javascript"></script><script>$(function() { initEditors(); }); </script>',
            'ui' => '<link href="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/jquery-ui/jquery-ui.min.css') . '" rel="stylesheet">
                     <script src="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/jquery-ui/jquery-ui.min.js') . '" type="text/javascript"></script>',
            'dt' => '<link href="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/jquery-ui/jquery-ui-timepicker-addon.min.css') . '" rel="stylesheet">
                     <script src="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/jquery-ui/jquery-ui-timepicker-addon.min.js') . '" type="text/javascript"></script>
                     <script>$(function() { initDateTime(); }); </script>',
            'fl' => '<script src="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/file-upload/jquery.fileupload.js') . '" type="text/javascript"></script>
                     <script src="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/file-upload/jquery.iframe-transport.js') . '" type="text/javascript"></script>
                     <link href="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/magnific-popup/magnific-popup.css') . '" rel="stylesheet">
                     <script src="' . mxGetUrl(SITEURL . '/' . LIBDIR . '/js/magnific-popup/jquery.magnific-popup.min.js') . '" type="text/javascript"></script>
                     <script>$(function() { initMagnific(); }); </script>',
            'ac' => '<script src="' . mxGetUrl(COREURL . '/js/autocomplete.inc.js') . '" type="text/javascript"></script>',
        );

        if (array_key_exists($eleType, $arrJsSet)) {
            foreach ($arrJsSet[$eleType] as $jscss) {
                if (!isset($this->incJs[$jscss])) {
                    $this->incJs[$jscss] = $arrJs[$jscss];
                }
            }
        }
    }

    private function text($d)
    {
        return '<input type="text" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d["attr"] . $d["class"] . ' title="' . $d["title"] . '" placeholder="' . $d["title"] . '" xtype="text" />';
    }

    private function autocomplete($d)
    {
        if (!isset($d["params"]) || $d["params"] == "")
            $d["params"] = array();
        $val = $d["value"];
        $str = "";
        if (isset($d["params"]["tag"]) && $d["params"]["tag"] == true) {
            $full = "";
            if (isset($d["params"]["full"]) && $d["params"]["full"] !== "") {
                $full = ' full';
            }
            if (!isset($d["params"]["tagwrap"]) || $d["params"]["tagwrap"] === "") {
                $str = '<ul class="mx-tag-wrap' . $full . '">' . setAutocompleteVal($d["value"]) . '</ul>';
            }
            $val = "";
        }
        $text = '<input type="text" autocomplete="off" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $val . '" ' . $d["attr"] . $d["class"] . ' title="' . $d["title"] . '" placeholder="' . $d["title"] . '" xtype="autocomplete" params="' . htmlspecialchars(json_encode($d["params"]), ENT_QUOTES, 'UTF-8') . '" />' . $str;
        return $text;
    }

    private function textarea($d)
    {
        return '<textarea name="' . $d["name"] . '" id="' . $d["id"] . '"' . $d["attr"] . $d["class"] . ' title="' . $d["title"] . '" placeholder="' . $d["title"] . '" xtype="textarea">' . $d['value'] . '</textarea>';
    }

    private function editor($d)
    {
        if (!isset($d["params"]) || $d["params"] == "")
            $d["params"] = array();

        $str = '<textarea name="' . $d["name"] . '" id="' . $d["id"] . '"' . $d["attr"] . $d["class"] . ' title="' . $d["title"] . '" xtype="editor" params="' . htmlspecialchars(json_encode($d["params"]), ENT_QUOTES, 'UTF-8') . '">' . $d['value'] . '</textarea>';
        return $str;
    }

    private function file($d)
    {
        $strF = "";
        if (isset($d['value'][0]) && is_array($d["value"])) {
            $files = explode(",", $d['value'][0]);
            $id = trim($d['value'][1]);
            foreach ($files as $k => $v) {
                if (file_exists(UPLOADPATH . '/' . $d["udir"] . '/' . $v) && is_file(UPLOADPATH . '/' . $d["udir"] . '/' . $v)) {
                    $param = array("fl" => $v, "fld" => $d["nameF"], "id" => $id);
                    $strFile = getFile(array("path" => $d["udir"] . '/' . $v, "title" => $v));
                    $strDel = '';
                    if (isset($id) && $id != "")
                        $strDel = '<a href="#" class="del rs" onclick="return mxDelFile(this,' . htmlspecialchars(json_encode($param), ENT_QUOTES, 'UTF-8') . ');"></a>';
                    $strF .= '<li title="' . filesize(UPLOADPATH . '/' . $d["udir"] . '/' . $v) . ' : ' . $v . '">' . $strFile . $strDel . '
                                    <input type="hidden" name="O' . $d["name"] . '[]" value="' . $v . '" xtype="hidden" />
                              </li>';
                }
            }
        }
        if (!isset($d["params"]) || $d["params"] == "")
            $d["params"] = array();
        $str = '<div class="mx-file-upload' . $d["class"] . '" ' . $d["attr"] . ' xtype="file" params="' . htmlspecialchars(json_encode($d["params"]), ENT_QUOTES, 'UTF-8') . '">
                    <div class="drop"><a>Browse<br> OR <br> Drop Here</a><input type="file" name="' . $d["name"] . '" multiple /></div>
                    <ul>' . $strF . '</ul>
                </div>';
        return $str;
    }

    private function select($d)
    {

        if (isset($d["default"]) && $d["default"] === false)
            $default = '';
        else
            $default = '<option value="" class="default">--' . strtoupper($d['title']) . '--</option>';
        return '<div class="select-box' . $d["class"] . '"' . $d["attr"] . '><select name="' . $d['name'] . '" id="' . $d['id'] . '" title="' . $d["title"] . '" xtype="select">' . $default . $d['value'] . '</select></div>';
    }

    public function checkbox($d)
    {
        $str = "";
        if (is_array($d["value"])) {
            if (isset($d['value'][0])) {
                foreach ($d['value'][0] as $k => $v) {
                    $chkd = "";
                    if (isset($d['value'][1]) && in_array($k, $d['value'][1]))
                        $chkd = ' checked="checked"';
                    $str .= '<li><i class="chk">' . $v . ' <input type="checkbox" name="' . $d['name'] . '[]" value="' . $k . '"  ' . $chkd . ' /><em></em></i></li>';
                }
            }
        } else {
            $chkd = "";
            if ($d['value'] != "" && $d['value'] > 0)
                $chkd = ' checked="checked"';
            $str .= '<li><i class="chk">' . $d['title'] . ' <input type="checkbox" name="' . $d["name"] . '" value="1"' . $chkd . ' /><em></em></i></li>';
        }
        return '<ul class="mx-list' . $d["class"] . '" title="' . $d["title"] . '"' . $d["attr"]  . $d["class"] .  ' xtype="checkbox">' . $str . '</ul>';
    }

    public function radio($d)
    {
        $str = "";
        if (isset($d['value'][0])) {
            foreach ($d['value'][0] as $k => $v) {
                $chkd = "";
                if (isset($d['value'][1]) && trim($d['value'][1]) == "$k") {
                    $chkd = ' checked="checked"';
                }
                $str .= '<li><i class="rdo">' . $v . ' <input type="radio" name="' . $d['name'] . '" value="' . $k . '"' . $chkd . ' /><em></em></i></li>';
            }
        }
        return '<ul title="' . $d["title"] . '" class="mx-list' . $d["class"] . '"' . $d["attr"] . ' xtype="radio">' . $str . '</ul>';
    }

    private function password($d)
    {
        return '<input type="password" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d["attr"] . $d["class"] . '  placeholder="' . $d["title"] . '" title="' . $d["title"] . '" xtype="password" />';
    }

    private function date($d)
    {
        if (!isset($d["params"]) || $d["params"] == "")
            $d["params"] = array();
        $str = '<input type="text" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d["attr"] . $d["class"]  . ' placeholder="' . $d["title"] . '" title="' . $d["title"] . '" xtype="date" params="' . htmlspecialchars(json_encode($d["params"]), ENT_QUOTES, 'UTF-8') . '" />';
        return $str;
    }

    private function time($d)
    {
        if (!isset($d["params"]) || $d["params"] == "")
            $d["params"] = array();
        $str = '<input type="text" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d["attr"] . $d["class"]  . ' placeholder="' . $d["title"] . '" title="' . $d["title"] . '" xtype="time" params="' . htmlspecialchars(json_encode($d["params"]), ENT_QUOTES, 'UTF-8') . '" />';
        return $str;
    }

    private function datetime($d)
    {
        if (!isset($d["params"]) || $d["params"] == "")
            $d["params"] = array();
        $str = '<input type="text" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d["attr"] . $d["class"] . ' placeholder="' . $d["title"] . '" title="' . $d["title"] . '" xtype="datetime" params="' . htmlspecialchars(json_encode($d["params"]), ENT_QUOTES, 'UTF-8') . '" />';
        return $str;
    }

    private function captcha($d)
    {
        return '<input type="text" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d["attr"] . $d["class"] . ' placeholder="' . $d["title"] . '" title="' . $d["title"] . '" xtype="captcha" />';
    }

    private function hidden($d)
    {
        return '<input type="hidden" name="' . $d["name"] . '" id="' . $d["id"] . '" value="' . $d["value"] . '"' . $d['attr'] . $d["class"] . ' xtype="hidden" />';
    }

    private function mxstring($d)
    {
        return $d["value"];
    }

    public function getFormMeta()
    {
        global $TPL;
        $arrMeta = array("metaTitle" => "", "metaKeyword" => "", "metaDesc" => "");
        if ($TPL->pageType == "edit" && isset($_REQUEST["id"])) {
            $arrMeta = array_merge($arrMeta, mxGetMetaArray($TPL->modName, intval($_REQUEST["id"])));
        }

        if ($TPL->pageType == "view") {
            extract($arrMeta);
        } else {
            $metaTitle = '<input type="text" name="metaTitle" id="metaTitle" value="' . $arrMeta['metaTitle'] . '" title="Meta Title" placeholder="meta title" />';
            $metaKeyword = '<textarea name="metaKeyword" id="metaKeyword" rows="4" title="Meta Keywords"  placeholder="meta keyword">' . $arrMeta["metaKeyword"] . '</textarea>';
            $metaDesc = '<textarea name="metaDesc" id="metaDesc" rows="4" title="Meta Description"  placeholder="meta description">' . $arrMeta["metaDesc"] . '</textarea>';
        }

        return '<li><label>Meta Title</label>' . $metaTitle . '</li><li><label>Meta Keywords</label>' . $metaKeyword . '</li><li><label>Meta Description</label>' . $metaDesc . '</li>';
    }

    private function getTitle($v = array(), $type = "")
    {
        $em = "";
        if (strpos($v["validate"], "required") !== false)
            $em = ' <em>*</em>';
        $strTitle = $v["title"] . $em . $v["info"];
        if ($v["type"] == "checkbox" && !is_array($v["value"]) && $type == "") {
            $strTitle = "";
        }

        return $strTitle;
    }

    private function getField($v = array())
    {
        $strField = "";
        if (count($v) > 0) {
            global $TPL;
            $this->mxFormJs($v["type"]);
            if ($TPL->pageType !== "view") {
                if (isset($v["class"]) && $v["class"] != "") {
                    if (in_array($v["type"], array("select", "checkbox", "radio", "file"))) {
                        $v["class"] = " " . $v["class"];
                    } else {
                        $v["class"] = ' class="' . $v["class"] . '"';
                    }
                }
                $strField = $this->{$v["type"]}($v);
            } else {
                $arrTxt = array("text", "textarea", "editor", "date", "datetime", "time", "mxstring", "autocomplete");
                $arrSkip = array("password", "captcha", "hidden");
                if (!in_array($v["type"], $arrSkip)) {
                    if (in_array($v["type"], $arrTxt)) {
                        $strField = $v["value"];
                    } else {
                        if ($v["type"] == "select") {
                            preg_match('@(selected="selected">([^<]+)<\/option>)@', $v["value"], $arr);
                            $strField = $arr[2];
                        } else if ($v["type"] == "checkbox") {
                            if (is_array($v["value"])) {
                                if (is_array($v["value"][0])) {
                                    $vals = array_intersect_key($v["value"][0], array_flip($v["value"][1]));
                                    $strField = implode(", ", $vals);
                                } else {
                                    $strField = $v["value"][0][$v["value"][1]];
                                }
                            } else {
                                $flg = "No";
                                if (isset($v["value"]))
                                    $flg = "YES";
                                $strField = $flg . " : " . $v["title"];
                            }
                        } else if ($v["type"] == "radio") {
                            $strField = $v["value"][0][$v["value"][1]];
                        } else if ($v["type"] == "file") {
                            if (isset($v['value'][0]) && trim($v['value'][0]) !== "") {
                                $files = explode(",", $v['value'][0]);
                                $strF = "";
                                foreach ($files as $k => $img) {
                                    $filePath = UPLOADPATH . '/' . $v["udir"] . '/' . $img;
                                    if (file_exists($filePath) && is_file($filePath)) {
                                        $strFile = getFile(array("path" => $v["udir"] . '/' . $img, "title" => $img));
                                        $strF .= '<li title="' . $img . '">' . $strFile . '</li>';
                                    }
                                }
                                $strField = '<div class="mx-file-upload">
                                                <ul>' . $strF . '</ul>
                                            </div>';
                            }
                        }
                    }
                }
            }
        }
        return $strField;
    }

    private function skipField($fld = "")
    {
        $flg = false;
        if (count($this->skip) > 0 && $fld !== "") {
            global $MXSETTINGS;
            if ($MXSETTINGS["MULTILINGUAL"] == 1 && isset($_REQUEST["langCode"]) && trim($_REQUEST["langCode"]) !== "") {
                if (isset($_REQUEST["langCode"]) && trim($_REQUEST["langCode"]) !== "") {
                    if (trim($_REQUEST["langCode"]) !== $MXSETTINGS["LANGDEFAULT"]) {
                        if (in_array($fld, $this->skip))
                            $flg = true;
                    }
                }
            }
        }
        return $flg;
    }

    public function getFormS($arr = array())
    {
        $strFrm = "";
        $strH = "";
        if (count($arr)) {
            foreach ($arr as $v) {
                if ($v) {
                    $defaults = array("type" => "text", "name" => "", "value" => "", "title" => "", "validate" => "", "msg" => "", "attr" => "", "attrp" => "", "class" => "", "info" => "", "default" => true, "params" => array(), "where" => "", "dtype" => "");
                    $v = array_merge($defaults, $v);

                    $v["id"] = $v["name"];
                    if ($v["type"] == 'hidden') {
                        $strH .= $this->{$v["type"]}($v);
                    } else {
                        $this->mxFormJs($v["type"]);
                        if ($v["type"] !== "select") {
                            if ($v["type"] == "text" || $v["type"] == "date" || $v["type"] == "autocomplete")
                                if (isset($_GET[$v["name"]]))
                                    $v["value"] = htmlspecialchars($_GET[$v["name"]]);
                        }
                        if (isset($_GET[$v["name"]]) && trim($_GET[$v["name"]]) !== "") {
                            if ($v["dtype"] !== "" && $v["where"] !== "") {
                                array_push($this->vals, htmlspecialchars($_GET[$v["name"]]));
                                $this->types .= $v["dtype"];
                                $this->where .= " " . $v["where"];
                            }
                            $this->param .= "&" . $v["name"] . "=" . htmlspecialchars($_GET[$v["name"]]);
                        }
                        $strFrm .= '<li' . $v['attrp'] . ' title="' . $v["title"] . '">' . $this->{$v["type"]}($v) . '</li>';
                    }
                }
            }
            if ($strFrm) {
                global $MXSHOWREC;
                if (!isset($_GET["btnSearch"]) && count($_GET) > 0) {
                    foreach ($_GET as $k => $v)
                        $strH .= '<input type="hidden" name="' . htmlspecialchars($k) . '" value="' . htmlspecialchars($v) . '" />';
                }
                $strFrm = '<div class="search-data">
                                <a href="#" class="del"></a>
                                <form name="frmSearch" id="frmSearch" action="" method="get">
                                    <ul>' . $strFrm . '
                                        <li>
                                            <input type="submit" name="btnSearch" id="btnSearch" value="&#xf0a9;" class="btn search fa">
                                        </li>
                                        <li>
                                            <input type="button" name="btnRest" id="btnReset" value="&#xf01e;" class="btn refresh fa" />
                                            <input type="hidden" name="showRec" id="showRec" value="' . $MXSHOWREC . '" />
                                        </li>
                                    </ul>' . implode("\n", $this->incJs) . $this->strCommon . $strH . '
                                </form>
                            </div>';
            }
        }
        return $strFrm;
    }

    public function getFormG($flds = array(), $vals = array(), $type = 0, $addDel = true, $callback = "")
    {
        global $MXMOD, $TPL;
        $arrDefauls = array("flds" => array(), "vals" => array(), "type" => 0, "addDel" => true, "callback" => "", "tfoot" => "");

        if (isset($flds["flds"])) {
            $params = array_merge($arrDefauls, $flds);
            extract($params);
        }

        if (is_array($vals)) {
            $rec = count($vals);
        }
        $str = "";
        $strTH = "";
        if ($rec < 1) {
            $rec = 1;
        }
        for ($i = 0; $i < $rec; $i++) {
            $strH = "";
            $strTD = "";
            foreach ($flds as $k => $v) {
                if (count($v)) {
                    $defaults = array("type" => "text", "name" => "", "value" => "", "title" => "", "validate" => "", "msg" => "", "attr" => "", "attrp" => "", "class" => "", "info" => "", "default" => true, "params" => array(), "where" => "");
                    $v = array_merge($defaults, $v);

                    if ($this->skipField($v["name"]))
                        continue;

                    $v["id"] = $v["name"] . "_" . $i;
                    if ($v["type"] == 'hidden') {
                        if (isset($vals[$i][$v["name"]]))
                            $v["value"] = $vals[$i][$v["name"]];

                        $v["name"] = $v["name"] . "[$i]";

                        $strH .= $this->getField($v);
                        //$strH .= '<input type="hidden" name="' . $v["name"] . "[$i]" . '" value="' . $vals[$i][$v["name"]] . '" xtype="hidden" />';
                    } else {
                        $validate = "";
                        if ($v["validate"]) {
                            $validate .= ' validateG="' . $v["validate"] . '" msg="' . $v["msg"] . '" title="' . $v["title"] . '"';
                            $this->validate["validateG"][$v["name"]][$i] = array("func" => $v["validate"], "msg" => $v["msg"], "params" => $v["params"]);
                        }

                        if ($v["type"] == 'file' && (!isset($v["udir"]) || $v["udir"] == "")) {
                            $udir = "";
                            if (isset($MXMOD["UDIR"][$v['name']]))
                                $udir = $MXMOD["UDIR"][$v['name']];
                            if (!isset($udir) || $udir == "")
                                $udir = $TPL->modName;
                            $v["udir"] = $udir;
                        }
                        if (isset($vals[$i][$v["name"]]))
                            $v["value"] = $vals[$i][$v["name"]];
                        $v["nameF"] = $v["name"];
                        $v["name"] = $v["name"] . "[$i]";

                        if ($type == 1) {
                            $strTD .= '<li' . $v['attrp'] . $validate . '><label>' . $this->getTitle($v) . '</label>' . $this->getField($v, "G") . '</li>';
                        } else {
                            $strTD .= '<td' . $v['attrp'] . $validate . '>' . $this->getField($v) . '</td>';
                            if ($i == 0)
                                $strTH .= '<th' . $v['attrp'] . '>' . $this->getTitle($v, "G") . '</th>';
                        }
                    }
                }
            }

            if ($type == 1) {
                if ($TPL->pageType !== "view" && $addDel)
                    $btnDel = '<li  class="del-grp"><a href="#" rel="" class="del row" data-callback="' . $callback . '"></a>' . $strH . '</li>';
                $str .= '<ul class="grp-set">' . $strTD . $btnDel . '</ul>';
            } else {
                if ($TPL->pageType !== "view" && $addDel)
                    $btnDel = '<td align="center" width="1%"><a href="#" rel="" class="del row" data-callback="' . $callback . '"></a>' . $strH . '</td>';
                $str .= '<tr class="grp-set">' . $strTD . $btnDel . '</tr>';
            }
        }
        $strTFoot = "";
        if (isset($tfoot) && $tfoot != "") {
            $strTFoot = "<tfoot>" . $tfoot . "</tfoot>";
        }

        $btnAdd = '';
        if ($type == 1) {
            if ($TPL->pageType !== "view" && $addDel)
                $btnAdd = '<div class="add-grp"><a href="#" class="add add-set" data-callback="' . $callback . '"></a></div>';
            return '<div class="grp-wrap">' . $btnAdd . $str . '</div>';
        } else {
            if ($TPL->pageType !== "view" && $addDel)
                $btnAdd = '<th align="center" class="add-grp"><a href="#" class="add add-set" data-callback="' . $callback . '"></a></th>';

            return '<table class="grp-wrap tbl-list" border="0" cellspacing="0" cellpadding="8" width="100%"><thead><tr>' . $strTH . $btnAdd . '</tr></thead><tbody>' . $str . '</tbody>' . $strTFoot . '</table>';
        }
    }

    public function getForm($arr = array())
    {
        $strFrm = "";
        $strH = '';
        $this->where = "";

        if (is_array($arr)) {
            global $TPL, $MXMOD;
            foreach ($arr as $v) {
                if (is_array($v)) {
                    $defaults = array("type" => "text", "name" => "", "value" => "", "title" => "", "validate" => "", "msg" => "", "attr" => "", "attrp" => "", "class" => "", "info" => "", "default" => "", "params" => array(), "where" => "");
                    $v = array_merge($defaults, $v);
                    if ($this->skipField($v["name"]))
                        continue;

                    $v["id"] = $v["name"];
                    if ($v["type"] == 'hidden') {
                        $strH .= $this->{$v["type"]}($v);
                    } else {
                        $this->mxFormJs($v["type"]);
                        if (isset($v["validate"])) {
                            $v["attrp"] .= ' validate="' . $v["validate"] . '" msg="' . $v["msg"] . '" title="' . $v["title"] . '"';
                            $this->validate[$v["name"]] = array("func" => $v["validate"], "msg" => $v["msg"], "params" => $v["params"]);
                        }
                        $v['nameF'] = $v['name'];
                        if ($v["type"] == 'file') {
                            $udir = "";
                            if (!isset($v["udir"]) && isset($MXMOD["UDIR"][$v['name']]))
                                $udir = $MXMOD["UDIR"][$v['name']];
                            else if (!isset($v["udir"]) || $v["udir"] == "")
                                $udir = $TPL->modName;
                            $v["udir"] = $udir;
                        }

                        $strFrm .= '<li' . $v['attrp'] . '><label>' . $this->getTitle($v) . '</label>' . $this->getField($v) . '</li>';
                    }
                }
            }
        }
        return $strFrm . $strH;
    }

    public function closeForm()
    {
        global $TPL, $MXSETTINGS;
        $strFrm = "";
        if ($TPL->pageType !== "view") {
            global $MXMOD;
            if (!$this->xAction) {
                if ($TPL->pageType == "edit")
                    $this->xAction = "UPDATE";
                else
                    $this->xAction = "ADD";
            }

            $langCode = $MXSETTINGS["LANGDEFAULT"];
            if (isset($_REQUEST["langCode"]) && trim($_REQUEST["langCode"]) !== "")
                $langCode = htmlspecialchars(trim($_REQUEST["langCode"]));

            $strHidden = '<input type="hidden" name="xAction" id="xAction" value="' . $this->xAction . '" />
                          <input type="hidden" name="modName" id="modName" value="' . $TPL->modName . '" />
                          <input type="hidden" name="pageType" id="pageType" value="' . $TPL->pageType . '" />
                          <input type="hidden" name="langCode" id="langCode" value="' . $langCode . '" />
                        <div class="mxdialog mx-file-browser" style="display: none;">
                            <div class="body" style="width: 80%; height: 90%;">
                                <a href="#" class="close del rl"></a>
                                <iframe id="mx-file-browser"  style="width: 100%; height: 100%;"></iframe>
                            </div>
                        </div>';

            if (isset($_REQUEST["id"]) && trim($_REQUEST["id"]) !== "")
                $strHidden .= '<input type="hidden" name="' . $MXMOD["PK"] . '" id="' . $MXMOD["PK"] . '" value="' . intval($_REQUEST["id"]) . '" />';

            if (isset($_REQUEST["parentLID"]) && trim($_REQUEST["parentLID"]) !== "")
                $strHidden .= '<input type="hidden" name="parentLID" id="parentLID" value="' . intval($_REQUEST["parentLID"]) . '" />';

            $strFrm = $strHidden . implode("\n", $this->incJs) . $this->strCommon;

            if ($this->validate) {
                $_SESSION["MX"][$TPL->modName]["mxValidate"] = $this->validate;
            }
        }
        return $strFrm;
    }
}
