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

		let dragged_item = null;
		let initial_order = [];

		const setupDraggables = () => {
			files.querySelectorAll(':scope > .file').forEach((card) => {
				card.draggable = true;
				card.querySelectorAll('a').forEach((a) => {
					a.draggable = false;
				});
			});
		};

		setupDraggables();

		const observer = new MutationObserver(setupDraggables);
		observer.observe(files, { childList: true });

		files.addEventListener('dragstart', (e) => {
			dragged_item = e.target.closest('#files > .file');
			if (!dragged_item) {
				return;
			}

			initial_order = Array.from(files.querySelectorAll(':scope > .file'));

			e.dataTransfer.effectAllowed = 'move';
			e.dataTransfer.setData('text/plain', ''); // Nutné pro Firefox

			requestAnimationFrame(() => {
				dragged_item.style.opacity = '0.4';
			});
		});

		files.addEventListener('dragover', (e) => {
			e.preventDefault();
			e.dataTransfer.dropEffect = 'move';

			const target_item = e.target.closest('#files > .file');
			if (!target_item || target_item === dragged_item) {
				return;
			}

			const children = Array.from(files.querySelectorAll(':scope > .file'));
			const dragged_index = children.indexOf(dragged_item);
			const target_index = children.indexOf(target_item);

			if (dragged_index < target_index) {
				target_item.after(dragged_item);
			} else {
				target_item.before(dragged_item);
			}
		});

		files.addEventListener('dragend', () => {
			if (!dragged_item) {
				return;
			}

			dragged_item.style.opacity = '';
			dragged_item = null;

			const current_order = Array.from(files.querySelectorAll(':scope > .file'));
			const has_changed = current_order.some((el, index) => el !== initial_order[index]);

			if (has_changed) {
				let sort_items = Array.from(files.querySelectorAll('#files .file-sort'));
				let sort_ids = [];
				sort_items.forEach((item)=>{
					sort_ids.push( item.dataset['id'] );
				});

				sort_ids = sort_ids.join(',');

				document.getElementById('sort_file_ids').value = sort_ids;

				JetAjaxForm.submit('sort_files_form', {
					showProgressIndicator: function (form) {
						//Progress.show();
					},

					hideProgressIndicator: function (form) {
						//Progress.hide();
					}
				});

			}
		});
	}
};
