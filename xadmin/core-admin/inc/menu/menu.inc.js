function initSortableMenu(levels) {
    $('.sortable').nestedSortable({
        forcePlaceholderSize: true,
        items: 'li',
        handle: 'div.drag',
        placeholder: 'menu-highlight',
        listType: 'ul',
        maxLevels: levels,
        opacity: .6,
        update: function () {
            serialized = $('ul.sortable').nestedSortable('serialize');
            //console.log(serialized);
            $.mxajax({
                url: ADMINURL + "/core-admin/inc/menu/menu.inc.php",
                data: serialized + "&xAction=updateAdminMenuOrder&modName=" + MODNAME,
                type: "POST",
                dataType: 'json'
            }).then(function (data) {
                //console.log(data);
            });
        }
    });
}