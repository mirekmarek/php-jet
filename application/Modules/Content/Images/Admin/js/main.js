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


		Sortable.init(images, {
			itemSelector: ':scope > .image',
			observe: true,
			onSort: (items, area) => {
				const sortIds = Array.from(area.querySelectorAll('.image-sort'))
					.map((item) => item.dataset.id)
					.join(',');

				document.getElementById('sort_image_ids').value = sortIds;

				JetAjaxForm.submit('sort_images_form', {
					showProgressIndicator: function () {},
					hideProgressIndicator: function () {}
				});
			}
		});
	}
};
