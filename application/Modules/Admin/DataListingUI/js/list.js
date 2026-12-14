const List = {
	selectAll: () => {
		const chb = document.getElementsByClassName('listing-select-checkbox');

		for (let i = 0; i < chb.length; i++) {
			chb[i].checked = true;
		}
		visibility.show('lisitn_btn_select_all');
		visibility.show('listing_btn_perform_operation');
	},
	unselectAll: () => {
		const chb = document.getElementsByClassName('listing-select-checkbox');

		for (let i = 0; i < chb.length; i++) {
			chb[i].checked = false;
		}
		visibility.hide('lisitn_btn_select_all');
		visibility.hide('listing_btn_perform_operation');
	},

	toggle: () => {
		if( List.getSelectedIds().length ) {
			visibility.show('lisitn_btn_select_all');
			visibility.show('listing_btn_perform_operation');
		} else {
			visibility.show('lisitn_btn_select_all');
			visibility.show('listing_btn_perform_operation');
		}
	},

	getSelectedIds: () => {
		const chb = document.getElementsByClassName('listing-select-checkbox');

		let ids = [];

		for (let i = 0; i < chb.length; i++) {
			if(chb[i].checked) {
				ids.push( chb[i].value );
			}
		}

		return ids;
	}
};
