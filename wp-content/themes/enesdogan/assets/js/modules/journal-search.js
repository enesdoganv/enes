/**
 * Live search across every Journal article (not just the current page of
 * the paginated feed): typing filters a dropdown of matching titles/excerpts
 * (matched text highlighted); picking one navigates straight to that article.
 * Article data comes from a JSON blob the server embeds once (#journal-search-data)
 * rather than a network request, so it works the same whether the page is
 * served fresh or from cache.
 */

const DIACRITICS_RE = /[̀-ͯ]/g;

function normalize(text) {
	return text.toLowerCase().normalize('NFD').replace(DIACRITICS_RE, '');
}

function highlight(text, query) {
	const normalizedText = normalize(text);
	const normalizedQuery = normalize(query);
	const index = normalizedText.indexOf(normalizedQuery);
	if (index === -1) return text;

	const before = text.slice(0, index);
	const match = text.slice(index, index + query.length);
	const after = text.slice(index + query.length);
	return `${before}<mark>${match}</mark>${after}`;
}

export default function initJournalSearch() {
	const search = document.querySelector('[data-journal-search]');
	const dataEl = document.getElementById('journal-search-data');
	if (!search || !dataEl) return;

	const input = search.querySelector('.live-search__input');
	const results = search.querySelector('.live-search__results');
	if (!input || !results) return;

	let items = [];
	try {
		items = JSON.parse(dataEl.textContent);
	} catch (e) {
		return;
	}
	if (!Array.isArray(items) || items.length === 0) return;

	const noResultsText = input.dataset.noResults || 'No matching articles';

	const closeResults = () => {
		results.hidden = true;
		results.innerHTML = '';
	};

	const renderResults = (query) => {
		const trimmed = query.trim();
		if (!trimmed) {
			closeResults();
			return;
		}

		const normalizedQuery = normalize(trimmed);
		const matches = items.filter(
			(item) =>
				normalize(item.title).includes(normalizedQuery) ||
				normalize(item.excerpt || '').includes(normalizedQuery)
		);

		results.innerHTML = '';

		if (matches.length === 0) {
			const li = document.createElement('li');
			li.className = 'live-search__empty';
			li.textContent = noResultsText;
			results.appendChild(li);
			results.hidden = false;
			return;
		}

		matches.slice(0, 8).forEach((item) => {
			const li = document.createElement('li');
			const button = document.createElement('button');
			button.type = 'button';
			button.setAttribute('role', 'option');
			button.innerHTML = highlight(item.title, trimmed);
			button.addEventListener('click', () => {
				window.location.href = item.url;
			});
			li.appendChild(button);
			results.appendChild(li);
		});

		results.hidden = false;
	};

	input.addEventListener('input', () => renderResults(input.value));

	input.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closeResults();
			input.blur();
		}
	});

	document.addEventListener('click', (event) => {
		if (!search.contains(event.target)) {
			closeResults();
		}
	});
}
