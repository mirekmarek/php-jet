const DisplayedColumnsSetting = {
	COLS_SEPARATOR: '',
	settings_visible: false,

	add_form_cols_id: '',
	update_form_cols_id: '',

	visible_cols: [],
	all_columns: [],
	URL: '',

	toggle() {
		const settingsEl = document.getElementById('column_schema_settings');
		const caretDown = document.getElementById('column_schema_settings_caret_down');
		const caretUp = document.getElementById('column_schema_settings_caret_up');

		this.settings_visible = !this.settings_visible;

		if (this.settings_visible) {
			this.actualizeSelected();
			if (caretUp) caretUp.style.display = '';
			if (caretDown) caretDown.style.display = 'none';
			if (settingsEl) settingsEl.style.display = '';
		} else {
			if (caretDown) caretDown.style.display = '';
			if (caretUp) caretUp.style.display = 'none';
			if (settingsEl) settingsEl.style.display = 'none';
		}
	},

	selectCol(key) {
		if (!this.visible_cols.includes(key)) {
			this.visible_cols.push(key);
			this.actualizeSelected();
		}
	},

	unselectCol(key) {
		this.visible_cols = this.visible_cols.filter(col => col !== key);
		this.actualizeSelected();
	},

	actualizeSelected() {
		const notSelectedContainer = document.getElementById('columns_not_selected');
		const selectedContainer = document.getElementById('columns_selected');

		const notVisibleCols = Object.keys(this.all_columns).filter(
			col => !this.visible_cols.includes(col)
		);

		notSelectedContainer.innerHTML = notVisibleCols.map(col => {
			const title = this.all_columns[col];
			return `
					<div class="list-group-item display_column_item">
						<button type="button" class="btn btn-success btn-sm" onclick="DisplayedColumnsSetting.selectCol('${col}')">
							<span class="fa fa-plus"> </span>
						</button> ${title}
					</div>
				`;
		}).join('');

		selectedContainer.innerHTML = this.visible_cols.map(col => {
			const title = this.all_columns[col];
			return `
					<div class="list-group-item display_column_item" data-key="${col}" draggable="true">
						<button type="button" class="btn btn-danger btn-sm" onclick="DisplayedColumnsSetting.unselectCol('${col}')">
							<span class="fa fa-minus"> </span>
						</button>
						<span class="fa fa-up-down"> </span> ${title}
					</div>
				`;
		}).join('');

		Sortable.init(selectedContainer, {
			itemSelector: '.display_column_item',
			onSort: (items) => {
				this.visible_cols = items.map(item => item.dataset.key);
			}
		});
	},

	set() {
		const schema = this.visible_cols.join(DisplayedColumnsSetting.COLS_SEPARATOR);
		window.location.href = this.URL.replace('SCHEMA', schema);
	},

	saveNewSchema() {
		const input = document.getElementById(DisplayedColumnsSetting.add_form_cols_id);
		if (input) {
			input.value = this.visible_cols.join(DisplayedColumnsSetting.COLS_SEPARATOR);
		}
		dialog.open('save_new_col_schema_dialog');
	},

	updateCurrentSchema() {
		const input = document.getElementById(DisplayedColumnsSetting.update_form_cols_id);
		if (input) {
			input.value = this.visible_cols.join(DisplayedColumnsSetting.COLS_SEPARATOR);
		}
		dialog.open('update_schema_dialog');
	}
};
