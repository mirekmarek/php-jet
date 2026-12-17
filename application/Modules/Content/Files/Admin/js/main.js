const fileManager = {
	uploadFile: function (form_id) {
		JetAjaxForm.submitMultiUpload(form_id, 'file', {
			showProgressIndicator: function (form) {
				Progress.show();
			},

			hideProgressIndicator: function (form) {
				Progress.hide();
			},

			onProgress: function (form, percent) {
				Progress.setProgressStatus( percent + '%' );
			},

			onSuccess: function (form, response_data) {
				fileManager.initSort();
			},

			onFormError: function (form, response_data) {
			},

			onAccessDenied: function (form) {
				alert('Access denied!');
			},

			onError: function (form) {
				alert('Unknown error ...');
			}
		});
	},

	getSelectedFiles: () => {
		return Array.from(document.querySelectorAll('#files .select_file_checkbox:checked'))
			.map((checkbox) => ({
				id: checkbox.value,
				file_name: checkbox.dataset['filename']
			}));

	},

	deleteFilesButtonToggle: () => {
		if(fileManager.getSelectedFiles().length) {
			visibility.show( 'delete_file_button' );
		} else {
			visibility.hide( 'delete_file_button' );
		}
	},

	deleteFile: ( id, file_name ) => {
		fileManager._delete([{
			id: id,
			file_name: file_name
		}]);
	},

	deleteFiles: () => {
		const files = fileManager.getSelectedFiles();
		if(files.length) {
			fileManager._delete(files);
		}
	},

	_delete: ( files ) => {
		const confirm_area = document.getElementById('file_delete_confirm_area');
		confirm_area.innerHTML = '';

		let file_ids = [];
		for(let i=0;i<files.length;i++) {
			let file = files[i];
			file_ids.push( file['id'] );

			const item = document.createElement('div');
			item.className = 'file-delete-item';
			item.textContent = file['file_name'];
			confirm_area.appendChild(item);
		}

		document.getElementById('delete_file_ids').value = file_ids.join(',');
		dialog.open('delete_file_confirm');
	},

	deleteConfirm: async () => {

		JetAjaxForm.submit('delete_files_form', {
			showProgressIndicator: function (form) {
				Progress.show();
			},

			hideProgressIndicator: function (form) {
				Progress.hide();
			},

			onSuccess: function (form, response_data) {
				fileManager.deleteFilesButtonToggle();
			},

			onFormError: function (form, response_data) {
				fileManager.deleteFilesButtonToggle();
			}

		});

		dialog.close('delete_file_confirm');

	},

	initSort: () => {
		const files = document.getElementById('files');
		if (!files || !files.querySelector('.file-sort')) {
			return;
		}

		Sortable.init(files, {
			itemSelector: ':scope > .file',
			observe: true,
			onSort: (items, area) => {
				const sortIds = Array.from(area.querySelectorAll('.file-sort'))
					.map((item) => item.dataset.id)
					.join(',');

				document.getElementById('sort_file_ids').value = sortIds;

				JetAjaxForm.submit('sort_files_form', {
					showProgressIndicator: function () {},
					hideProgressIndicator: function () {}
				});
			}
		});
	}

};
