const AJAX = {
	/**
	 * Replacement for $.ajax
	 * @param {string} url
	 * @param {object} options
	 * @param {string} [options.method='GET'] - HTTP method (also accepts `type` for jQuery compatibility)
	 * @param {object|FormData|URLSearchParams|string|null} [options.data=null]
	 * @param {object} [options.headers={}]
	 * @param {string} [options.dataType='json'] - 'json', 'text', 'blob', or 'response' (raw Response)
	 * @param {function|null} [options.success=null] - Callback executed on success: (result, response) => {}
	 * @param {function|null} [options.error=null] - Callback executed on error: (error) => {}
	 * @param {function|null} [options.complete=null] - Callback executed after request finishes (success or error)
	 */
	async do(url, options = {}) {
		const {
			method = options.type || 'GET',
			data = null,
			headers = {},
			dataType = options.responseType || 'json',
			success = null,
			error = null,
			complete = null
		} = options;

		const config = {
			method: method.toUpperCase(),
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				...headers
			}
		};

		if (data !== null) {
			if (config.method === 'GET' || config.method === 'HEAD') {
				const params = new URLSearchParams(data).toString();
				url += (url.includes('?') ? '&' : '?') + params;
			} else if (data instanceof FormData) {
				// Do not set Content-Type manually for FormData (browser sets the boundary)
				config.body = data;
			} else if (data instanceof URLSearchParams) {
				config.body = data;
			} else if (typeof data === 'object') {
				config.headers['Content-Type'] = 'application/json; charset=UTF-8';
				config.body = JSON.stringify(data);
			} else {
				config.body = data;
			}
		}

		try {
			const response = await fetch(url, config);

			if (!response.ok) {
				throw new Error(`HTTP error ${response.status}: ${response.statusText}`);
			}

			let result;
			if (dataType === 'text') {
				result = await response.text();
			} else if (dataType === 'json') {
				result = await response.json();
			} else if (dataType === 'blob') {
				result = await response.blob();
			} else {
				result = response;
			}

			if (typeof success === 'function') {
				success(result, response);
			}

			return result;
		} catch (err) {
			if (typeof error === 'function') {
				error(err);
				return;
			}
			console.error('AJAX error:', err);
			throw err;
		} finally {
			if (typeof complete === 'function') {
				complete();
			}
		}
	},

	/**
	 * Replacement for $('#element').load(url, [data], [callback])
	 * @param {string} element_id - Target element ID without '#'
	 * @param {string} url
	 * @param {object|FormData|URLSearchParams|function|null} [data=null] - Optional payload (uses POST if provided), or callback directly
	 * @param {function|null} [onLoaded=null] - Callback executed after HTML is inserted and scripts are run: (html, el) => {}
	 */
	async loadHtml(element_id, url, data = null, onLoaded = null) {

		if (typeof data === 'function') {
			onLoaded = data;
			data = null;
		}

		const el = document.getElementById(element_id);
		if (!el) {
			console.warn(`AJAX.loadHtml: Element #${element_id} not found.`);
			return false;
		}

		const html = await this.do(url, {
			method: data ? 'POST' : 'GET',
			data,
			dataType: 'text'
		});

		el.innerHTML = html;

		el.querySelectorAll('script').forEach((oldScript) => {
			const newScript = document.createElement('script');
			Array.from(oldScript.attributes).forEach((attr) => {
				newScript.setAttribute(attr.name, attr.value);
			});
			newScript.appendChild(document.createTextNode(oldScript.innerHTML));
			oldScript.parentNode.replaceChild(newScript, oldScript);
		});

		if (typeof onLoaded === 'function') {
			onLoaded(html, el);
		}

		return true;
	}
};