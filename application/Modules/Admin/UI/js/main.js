document.addEventListener("DOMContentLoaded", () => {
	const main_toolbar = document.getElementById("main-toolbar");
	if (main_toolbar) {
		const main_col = document.getElementById("main-col");
		const main_toolbar_initial_offset = main_toolbar.offsetTop;
		const main_toolbar_height = main_toolbar.offsetHeight;
		const main_col_initial_padding_top = main_col ? main_col.style.paddingTop : "";

		window.addEventListener("scroll", () => {
			if (window.scrollY > main_toolbar_initial_offset) {
				main_toolbar.classList.add("main-toolbar-sticky");
				if (main_col) {
					main_col.style.paddingTop = main_toolbar_height + "px";
				}
			} else {
				main_toolbar.classList.remove("main-toolbar-sticky");
				if (main_col) {
					main_col.style.paddingTop = main_col_initial_padding_top;
				}
			}
		}, { passive: true });
	}


	const dropdownSelector = '.dropdown, .btn-group, .dropup, .dropleft, .dropright';

	const closeAllDropdowns = (exceptDropdown = null) => {
		document.querySelectorAll(dropdownSelector).forEach(dropdown => {
			if (!dropdown.classList.contains('show') || dropdown === exceptDropdown) {
				return;
			}
			dropdown.classList.remove('show');
			dropdown.querySelector('.dropdown-menu')?.classList.remove('show');
			dropdown.querySelector('[data-toggle="dropdown"]')?.setAttribute('aria-expanded', 'false');
		});
	};

	document.addEventListener('click', (e) => {
		const dropdownToggle = e.target.closest('[data-toggle="dropdown"]');
		if (dropdownToggle) {
			e.preventDefault();
			const dropdown = dropdownToggle.closest(dropdownSelector);
			const menu = dropdown?.querySelector('.dropdown-menu');

			if (!dropdown || !menu) {
				return;
			}

			const isOpening = !dropdown.classList.contains('show');
			closeAllDropdowns(dropdown);

			dropdown.classList.toggle('show', isOpening);
			menu.classList.toggle('show', isOpening);
			dropdownToggle.setAttribute('aria-expanded', isOpening ? 'true' : 'false');
			return;
		}


		const tabToggle = e.target.closest('[data-toggle="tab"], [data-toggle="pill"]');
		if (tabToggle) {
			e.preventDefault();

			const targetSelector = tabToggle.getAttribute('data-target') || tabToggle.getAttribute('href');
			if (!targetSelector || targetSelector === '#') {
				return;
			}

			const targetPane = document.querySelector(targetSelector);
			if (!targetPane) {
				return;
			}

			const navContainer = tabToggle.closest('.nav, .nav-tabs, .nav-pills');
			if (navContainer) {
				navContainer.querySelectorAll('[data-toggle="tab"], [data-toggle="pill"]').forEach(tab => {
					tab.classList.remove('active');
					tab.setAttribute('aria-selected', 'false');
				});
			}

			tabToggle.classList.add('active');
			tabToggle.setAttribute('aria-selected', 'true');

			const tabContent = targetPane.parentElement;
			if (tabContent) {
				Array.from(tabContent.children).forEach(pane => {
					if (pane.classList.contains('tab-pane')) {
						pane.classList.remove('active', 'show');
					}
				});
			}

			targetPane.classList.add('active', 'show');
			return;
		}


		if (!e.target.closest('.dropdown-menu')) {
			closeAllDropdowns();
		}
	});


	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			closeAllDropdowns();
		}
	});

});

const Progress = {
	show: () => {
		document.getElementById('__progress_prc__').innerHTML = '';
		document.getElementById('__progress__').showModal();
	},
	hide: () => {
		document.getElementById('__progress__').close();
		document.getElementById('__progress_prc__').innerHTML = '';
	},
	setProgressStatus: ( status ) => {
		document.getElementById('__progress_prc__').innerHTML = status;
	}
};
