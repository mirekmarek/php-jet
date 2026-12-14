const ImagesHandler = {
	uploadImage: function (form_id) {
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
				ImagesHandler.initSort();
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

	getSelectedImage: () => {
		return Array.from(document.querySelectorAll('#images .select_image_checkbox:checked'))
			.map((checkbox) => ({
				id: checkbox.value,
				thb_url: checkbox.dataset['thburl']
			}));

	},

	deleteImagesButtonToggle: () => {
		if(ImagesHandler.getSelectedImage().length) {
			visibility.show( 'delete_image_button' );
		} else {
			visibility.hide( 'delete_image_button' );
		}
	},

	deleteImage: ( id, thb_url ) => {
		ImagesHandler._delete([{
			id: id,
			thb_url: thb_url
		}]);
	},

	deleteImages: () => {
		const images = ImagesHandler.getSelectedImage();
		if(images.length) {
			ImagesHandler._delete(images);
		}
	},

	_delete: ( images ) => {

		let html = '';
		let image_ids = [];
		for(let i=0;i<images.length;i++) {
			let image = images[i];
			image_ids.push( image['id'] );

			html += '<div class="image-delete-thumbnail" style="background-image: url('+image['thb_url']+');"></div>';
		}

		document.getElementById('delete_image_ids').value = image_ids.join(',');
		document.getElementById('image_delete_confirm_area').innerHTML = html;
		dialog.open('delete_image_confirm');
	},

	deleteConfirm: async () => {

		JetAjaxForm.submit('delete_images_form', {
			showProgressIndicator: function (form) {
				Progress.show();
			},

			hideProgressIndicator: function (form) {
				Progress.hide();
			},

			onSuccess: function (form, response_data) {
				ImagesHandler.deleteImagesButtonToggle();
			},

			onFormError: function (form, response_data) {
				ImagesHandler.deleteImagesButtonToggle();
			}

		});

		dialog.close('delete_image_confirm');

	},

	initSort: () => {
		const images = document.getElementById('images');
		if (!images || !images.querySelector('.image-sort')) {
			return;
		}

		let dragged_item = null;
		let initial_order = [];

		const setupDraggables = () => {
			images.querySelectorAll(':scope > .image').forEach((card) => {
				card.draggable = true;
				card.querySelectorAll('a').forEach((a) => {
					a.draggable = false;
				});
			});
		};

		setupDraggables();

		const observer = new MutationObserver(setupDraggables);
		observer.observe(images, { childList: true });

		images.addEventListener('dragstart', (e) => {
			dragged_item = e.target.closest('#images > .image');
			if (!dragged_item) {
				return;
			}

			initial_order = Array.from(images.querySelectorAll(':scope > .image'));

			e.dataTransfer.effectAllowed = 'move';
			e.dataTransfer.setData('text/plain', ''); // Nutné pro Firefox

			requestAnimationFrame(() => {
				dragged_item.style.opacity = '0.4';
			});
		});

		images.addEventListener('dragover', (e) => {
			e.preventDefault();
			e.dataTransfer.dropEffect = 'move';

			const target_item = e.target.closest('#images > .image');
			if (!target_item || target_item === dragged_item) {
				return;
			}

			const children = Array.from(images.querySelectorAll(':scope > .image'));
			const dragged_index = children.indexOf(dragged_item);
			const target_index = children.indexOf(target_item);

			if (dragged_index < target_index) {
				target_item.after(dragged_item);
			} else {
				target_item.before(dragged_item);
			}
		});

		images.addEventListener('dragend', () => {
			if (!dragged_item) {
				return;
			}

			dragged_item.style.opacity = '';
			dragged_item = null;

			const current_order = Array.from(images.querySelectorAll(':scope > .image'));
			const has_changed = current_order.some((el, index) => el !== initial_order[index]);

			if (has_changed) {
				let sort_items = Array.from(images.querySelectorAll('#images .image-sort'));
				let sort_ids = [];
				sort_items.forEach((item)=>{
					sort_ids.push( item.dataset['id'] );
				});

				sort_ids = sort_ids.join(',');

				document.getElementById('sort_image_ids').value = sort_ids;

				JetAjaxForm.submit('sort_images_form', {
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
