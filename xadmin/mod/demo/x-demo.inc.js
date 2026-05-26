$(document).ready(function () {

    $("a.alert").click(function () {
        var sssss = $.mxalert({
            msg: 'Here is test mx alert'
        });
        return false;
    });

    var $mypopup;
    $("a.popup").click(function () {
        $mypopup = $('div.sample-popup').mxpopup({
            auto: true,
            time: 5000
        });
        return false;
    });

    $("div.sample-popup input.button").click(function () {
        if (typeof ($mypopup) !== 'undefined')
            $mypopup.hidemxdialog();
        return false;
    });

    $("a.confirm").click(function () {
        $mxpopupaa = $.mxconfirm({
            top: "-20%",
            auto: false,
            time: 2000,
            msg: "Confirm sample message.",
            buttons: {
                "ok": {
                    "action": function () {
                        $mxpopupaa.hidemxdialog();
                        return false;
                    }
                },
                "Cancel": {
                    "action": function () {
                        $mxpopupaa.hidemxdialog();
                        return false;
                    }
                },
                "Close": {
                    "action": function () {
                        $mxpopupaa.hidemxdialog();
                        return false;
                    }
                }
            }
        });
        return false;
    });
});