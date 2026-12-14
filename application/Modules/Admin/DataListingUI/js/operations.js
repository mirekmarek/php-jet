const ListOperation = {
	showDialog: () => {
		dialog.open('perform_operation_dialog');

		ListOperation.actualizeSelectedIds();
	},
	select: ( key ) => {
		const selected_items = document.getElementById('list_operation_menu').querySelector('.selected');
		if(selected_items) {
			selected_items.classList.remove('selected');
		}

		const selected_forms = document.getElementById('list_operation_forms').querySelector('.selected');
		if(selected_forms) {
			selected_forms.classList.remove('selected');
		}


		document.getElementById('list_operation_menu_item_'+key).classList.add('selected');
		document.getElementById('list_operation_form_area_'+key).classList.add('selected');

		ListOperation.actualizeSelectedIds();
	},

	actualizeSelectedIds: ()=> {
		const selected_ids = document.getElementById('list_operation_forms').querySelectorAll('.selected_ids');

		const ids = List.getSelectedIds().join(',');

		selected_ids.forEach( input => input.value = ids );

	}
};
