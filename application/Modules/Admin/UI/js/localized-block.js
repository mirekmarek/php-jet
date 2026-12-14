const LocalesBlock = {
	translator_service_url: '',
	copy_form: null,
	translate_content: false,

	onSelect: ( locale ) => {
		Cookies.set('selected_locale', locale, undefined, '/');
	},

	copyContentStart: ( source_locale, form, translate_content ) => {
		LocalesBlock.copy_form = form;
		LocalesBlock.translate_content = translate_content;

		[...document.getElementsByClassName('__copy_source')].forEach( ( el ) => {
			el.checked = el.value == source_locale;
		} );

		[...document.getElementsByClassName('__copy_target')].forEach( ( el ) => {
			el.checked = el.value != source_locale;
			el.disabled = !el.checked;
		} );

		dialog.open('copy_localized_dialog');
	},

	copyContentSourceSelected: ( source_locale ) => {
		[...document.getElementsByClassName('__copy_target')].forEach( ( el ) => {
			el.checked = el.value != source_locale;
			el.disabled = !el.checked;
		} );
	},

	copyContent: async () => {
		Progress.show();

		let source_locale = '';
		let target_locales = [];
		let form_fields = [];

		[...document.getElementsByClassName('__copy_source')].forEach( ( el ) => {
			if(el.checked) {
				source_locale = el.value;
			}
		} );

		[...document.getElementsByClassName('__copy_form_field')].forEach( ( el ) => {
			if(el.checked) {
				form_fields.push(el.value);
			}
		} );

		[...document.getElementsByClassName('__copy_target')].forEach( ( el ) => {
			if(
				el.checked &&
				el.value!=source_locale
			) {
				target_locales.push( el.value );
			}
		} );

		let source_data = {};
		[...LocalesBlock.copy_form.elements].forEach( ( el ) => {
			if(el.name.startsWith('localized['+source_locale+'][')) {
				let name = el.name.substring( ('localized['+source_locale+']').length );
				name = name.replace('[', '');
				name = name.replace(']', '');


				switch(el.type) {
					case 'checkbox':
					case 'radio':
						source_data[name] = el.checked;
						break;
					case 'select-one':
						source_data[name] = el.options[el.selectedIndex].value;
						break;
					case 'select-multiple':
						source_data[name] = [];
						[...el.options].forEach( ( option ) => {
							if(option.selected) {
								source_data[name].push( option.value );
							}
						} );
						break;
					default:
						source_data[name] = el.value;
						break;
				}

			}
		} );

		for( let c=0;c<LocalesBlock.copy_form.elements.length;c++ ) {
			const el = LocalesBlock.copy_form.elements[c];

			if(!el.name.startsWith('localized[')) {
				continue;
			}


			for(let l=0;l<target_locales.length;l++) {
				let target_locale = target_locales[l];

				if(!el.name.startsWith('localized['+target_locale+'][')) {
					continue;
				}

				let name = el.name.substring( ('localized['+target_locale+']').length );
				name = name.replace('[', '');
				name = name.replace(']', '');

				if(!form_fields.includes(name)) {
					continue;
				}


				switch(el.type) {
					case 'checkbox':
					case 'radio':
						el.checked = source_data[name];
						break;
					case 'select-one':
						[...el.options].forEach( ( option ) => {
							option.selected = source_data[name] == option.value;
						} );
						break;
					case 'select-multiple':
						[...el.options].forEach( ( option ) => {
							option.selected = source_data[name].includes( option.value );
						} );
						break;
					case 'hidden':
					case 'number':
						el.value = source_data[name];
						break;
					default:
						if(LocalesBlock.translate_content) {
							let rq = new FormData();
							rq.set('from_locale', source_locale);
							rq.set('to_locale', target_locale);
							rq.set('text', source_data[name]);

							const response = await fetch(
								LocalesBlock.translator_service_url,
								{
									method: 'POST',
									body: rq
								});

							const data = await response.json();

							if(data['result']=='ok') {
								el.value = data['data']['translation'];
							} else {
								alert( data['data']['error_message'] );
							}

						} else {
							el.value = source_data[name];
						}
						break;
				}

			}
		}

		Progress.hide();
		dialog.close('copy_localized_dialog');
	}

};
