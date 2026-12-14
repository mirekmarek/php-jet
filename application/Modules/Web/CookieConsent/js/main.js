class CookieConsentState {
	constructor(stats, marketing, mesurement) {
		this.stats = stats;
		this.marketing = marketing;
		this.mesurement = mesurement;
	}
}

const CookieConsent = {
	uri_custom: "",
	uri_accept_all: "",
	uri_reject_all: "",


	callHandlers: ( state ) => {
		if(!window['CookieConsentHandlers']) {
			return;
		}

		for(let i=0;i<window['CookieConsentHandlers'].length;i++) {
			try {
				window['CookieConsentHandlers'][i]( state );
			} catch (error) {
			}
		}
	},

	acceptAll: async () => {
		let state = new CookieConsentState( true, true, true );
		CookieConsent.callHandlers( state );

		await fetch(CookieConsent.uri_accept_all);
		effects.fadeOut( 'cookie_consent_main_container' );
	},

	rejectAll: async () => {
		await fetch(CookieConsent.uri_reject_all);
		effects.fadeOut( 'cookie_consent_main_container' );

		let state = new CookieConsentState(false, false, false);

		CookieConsent.callHandlers( state );

	},

	customize: () => {
		effects.fadeOut( 'cookie-settings-default', 'fast', () => {
			effects.fadeIn('cookie-settings-custom');
		} );
	},

	saveSettings: async () => {
		let groups = [];

		Array.from(document.getElementsByClassName('cookie_group_checkbox')).forEach(
			function(element) {
				if(element.checked) {
					groups.push( element.value );
				}
			}
		);

		let groupEnabled = function( group ) {
			return (groups.indexOf(group)>-1);
		};

		let state = new CookieConsentState(
			groupEnabled('stats'),
			groupEnabled('marketing'),
			groupEnabled('mesurement')
		);


		groups = groups.join(',');

		await fetch(CookieConsent.uri_custom+"&groups="+groups);
		effects.fadeOut( 'cookie_consent_main_container' );

		CookieSettings.callHandlers( state );
	},

	toggleInfo: ( code ) => {
		effects.slideToggle('cookie_group_info_'+code);
	},

	switchGroup: ( node ) => {
		let checkbox = document.getElementById(node.dataset.for);
		let button = node.querySelector('.cookie_switcher_button');

		node.style.transitionProperty = 'all';
		button.style.transitionProperty = 'all';

		node.style.transitionDuration = '500ms';
		button.style.transitionDuration = '500ms';


		if(node.dataset.checked=='1') {
			node.style.backgroundColor = '#ffffff';
			button.style.left = '24px';

			node.dataset.checked = '0';
			checkbox.checked = false;

		} else {
			node.style.backgroundColor = '#00cf4b';
			button.style.left = '3px';

			node.dataset.checked = '1';
			checkbox.checked = true;
		}

	}

};