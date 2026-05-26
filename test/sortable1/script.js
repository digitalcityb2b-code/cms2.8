$(document).ready(function () {
	$('.sortable').nestedSortable({
		forcePlaceholderSize: true,
		items: 'li',
		handle: 'a',
		placeholder: 'menu-highlight',
		listType: 'ul',
		maxLevels: 2,
		opacity: .6,
		update:function() {
			serialized = $('ul.sortable').nestedSortable('serialize');
			console.log(serialized);
		}
	});
});