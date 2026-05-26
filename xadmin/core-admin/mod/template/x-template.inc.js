function validateTpl() {
    var reqSet = false;
    $("table.tbl-list tbody tr").each(function () {
        var modType = $(this).find("select.modType").val();
        if ($(this).find("input.metaKey").val() != "") {
            if (modType == 0) {
                if ($(this).find("select.tblMaster").val() != "" && $(this).find("select.pkMaster").val() != "") {
                    reqSet = true;
                }
            } else {
                if ($(this).find("input.metaTitle").val() != "") {
                    reqSet = true;
                }
            }
        }
    });
    return reqSet;
}

$(document).ready(function () {
    $("div.nav-right a.fa-save").click(function () {
        if (validateTpl()) {
            showMxLoader();
            $.mxajax({
                url: MODINCURL,
                type: "POST",
                data: $("form#frmAddEdit").serialize(),
                dataType: "json",
            }).then(function (resp) {
                hideMxLoader(resp.msg);
            });
        } else {
            $.mxalert({ msg: "Nothing to add, please select something" });
        }
        return false;
    });

    $("select.modType").change(function () {
        var val = $(this).val();
        var parent = $(this).closest("tr");
        parent.find("ul.dynamic,ul.static").slideUp();
        if (val == 0) {
            parent.find("ul.dynamic").slideDown();
            parent.find("input.metaKey").removeAttr("readonly");
        } else {
            parent.find("ul.static").slideDown();
            parent.find("input.metaKey").attr("readonly", "readonly");
            parent.find("input.metaKey").val(parent.find(".modSeoUri").text());
        }
    });
    $("select.modType").trigger("change");

    $("select.tblMaster").change(function () {
        var table = $(this).val();
        var parent = $(this).closest("ul.tbl-form");
        var el = $(this);
        if (table != "") {
            $.mxajax({
                type: "POST",
                url: MODINCURL,
                data: { xAction: "getTableFields", table: table },
                dataType: "json",                
            }).then(function (result) {
                if (typeof result.data != 'undefined') {
                    parent.find("select.pkMaster,select.tplFileCol,select.titleMaster").each(function () {
                        $(this).html('<option value="">--' + $(this).attr("title") + '--</option>' + result.data);
                    });
                }
            });              
           
        } else {
            parent.find("select.pkMaster,select.tplFileCol,select.titleMaster").each(function () {
                $(this).html('<option value="">--' + $(this).attr("title") + '--</option>');
            });
        }
    });

    $("select.tblDetail").change(function () {
        var table = $(this).val();
        var parent = $(this).closest("ul.tbl-form");
        if (table != "") {
            var mval = parent.find("input.metaKeyD").val();
            if ($.trim(mval) == "") {
                parent.find("input.metaKeyD").val(table);
            }
             $.mxajax({
                type: "POST",
                url: MODINCURL,
                data: { xAction: "getTableFields", table: table },
                dataType: "json",             
            }).then(function (result) {
                if (typeof result.data != 'undefined') {
                    parent.find("select.pkDetail,select.titleDetail").each(function () {
                        $(this).html('<option value="">--' + $(this).attr("title") + '--</option>' + result.data);
                    });
                }
            });    

        } else {
            parent.find("select.pkDetail,select.titleDetail").each(function () {
                $(this).html('<option value="">--' + $(this).attr("title") + '--</option>');
            });
        }
    });

    $("ul.toggle h3").click(function(){
        $(this).parent().find("div.mod-items").slideToggle();
        return false;
    });

});