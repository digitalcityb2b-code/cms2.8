$(document).ready(function () {
	$('.sortable').nestedSortable({
		forcePlaceholderSize: true,
		items: 'li',
		handle: 'div.drag',
		placeholder: 'menu-highlight',
		listType: 'ul',
		maxLevels: 6,
		opacity: .6,
		update:function() {
			serialized = $('ul.sortable').nestedSortable('serialize');
			console.log(serialized);
		}
	});
});