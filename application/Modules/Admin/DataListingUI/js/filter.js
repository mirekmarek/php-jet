const Filter = {
	toggle: ()=>{
		visibility.toggle('filter_caret_up');
		visibility.toggle('filter_caret_down');
		visibility.toggle('filter');

	},

	reset: ( filter_id )=> {

		const container = document.getElementById('filter_'+filter_id);

		if (container) {
			const fields = container.querySelectorAll('input, select, textarea');

			fields.forEach(field => {
				const tag = field.tagName.toLowerCase();
				const type = field.type ? field.type.toLowerCase() : '';

				if (type === 'checkbox' || type === 'radio') {
					field.checked = false;
				} else if (tag === 'select') {
					field.selectedIndex = field.multiple ? -1 : 0;
				} else if (tag === 'input' || tag === 'textarea') {
					field.value = '';
				}
			});
		}

		document.getElementById('filter_form').submit();
	}
};
