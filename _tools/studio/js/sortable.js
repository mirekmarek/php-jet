const Sortable = {
	/**
	 * Initializes native HTML5 drag-and-drop sorting on a container element.
	 * Works for both vertical lists and grids.
	 *
	 * @param {string|HTMLElement} container - Container element or its ID
	 * @param {object} [options]
	 * @param {string} [options.itemSelector='[draggable="true"]'] - Selector for sortable items
	 * @param {boolean} [options.observe=false] - Auto-enable draggable on dynamically added items (e.g. after AJAX upload)
	 * @param {function|null} [options.onSort=null] - Callback executed ONLY if order actually changed: (items, area) => {}
	 */
	init(container, options = {}) {
		const area = (typeof container === 'string')
			? document.getElementById(container)
			: container;

		if (!area) {
			return;
		}

		const {
			itemSelector = '[draggable="true"]',
			observe = false,
			onSort = null
		} = options;

		const findItem = (el) => {
			if (!el || !area.contains(el)) {
				return null;
			}
			const items = Array.from(area.querySelectorAll(itemSelector));
			return items.find((item) => item === el || item.contains(el)) || null;
		};

		const setupDraggables = () => {
			area.querySelectorAll(itemSelector).forEach((item) => {
				item.draggable = true;
				item.querySelectorAll('a').forEach((a) => {
					a.draggable = false;
				});
			});
		};

		// Set draggable immediately (safe even if already initialized)
		if (observe) {
			setupDraggables();
		}

		if (area.dataset.sortInitialized) {
			return;
		}
		area.dataset.sortInitialized = '1';

		if (observe) {
			const observer = new MutationObserver(setupDraggables);
			observer.observe(area, { childList: true });
		}

		let draggedItem = null;
		let initialOrder = [];

		area.addEventListener('dragstart', (e) => {
			const item = findItem(e.target);
			if (!item) {
				return;
			}

			draggedItem = item;
			initialOrder = Array.from(area.querySelectorAll(itemSelector));

			e.dataTransfer.effectAllowed = 'move';
			e.dataTransfer.setData('text/plain', ''); // Required for Firefox

			requestAnimationFrame(() => {
				draggedItem.classList.add('dragging');
				draggedItem.style.opacity = '0.4';
			});
		});

		area.addEventListener('dragover', (e) => {
			e.preventDefault();
			e.dataTransfer.dropEffect = 'move';

			if (!draggedItem) {
				return;
			}

			const target = findItem(e.target);
			if (!target || target === draggedItem) {
				return;
			}

			const items = Array.from(area.querySelectorAll(itemSelector));
			const draggedIndex = items.indexOf(draggedItem);
			const targetIndex = items.indexOf(target);

			// Index comparison works seamlessly for both vertical lists AND grids
			if (draggedIndex < targetIndex) {
				target.after(draggedItem);
			} else {
				target.before(draggedItem);
			}
		});

		area.addEventListener('drop', (e) => {
			e.preventDefault();
		});

		area.addEventListener('dragend', () => {
			if (!draggedItem) {
				return;
			}

			draggedItem.classList.remove('dragging');
			draggedItem.style.opacity = '';
			draggedItem = null;

			if (typeof onSort === 'function') {
				const currentOrder = Array.from(area.querySelectorAll(itemSelector));
				const hasChanged = currentOrder.some((el, i) => el !== initialOrder[i]);

				if (hasChanged) {
					onSort(currentOrder, area);
				}
			}
		});
	}
};