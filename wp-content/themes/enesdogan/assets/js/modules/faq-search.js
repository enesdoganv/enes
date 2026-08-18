/**
 * Live FAQ search: typing filters a dropdown of matching questions (with the
 * matched text highlighted) below the search box; picking one jumps to and
 * briefly highlights the full answer in the list underneath.
 */

const DIACRITICS_RE = /[̀-ͯ]/g;

function slugify(text) {
	return text
		.toLowerCase()
		.normalize('NFD')
		.replace(DIACRITICS_RE, '')
		.replace(/[^a-z0-9]+/g, '-')
		.replace(/(^-|-$)/g, '');
}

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

function buildItems(list) {
	const items = [];
	const usedIds = new Set();
	let current = null;

	Array.from(list.children).forEach((el) => {
		if (el.tagName === 'H2') {
			let id = slugify(el.textContent || '');
			if (!id) id = 'question';
			let unique = id;
			let n = 2;
			while (usedIds.has(unique)) {
				unique = `${id}-${n}`;
				n += 1;
			}
			usedIds.add(unique);
			el.id = unique;

			current = {
				id: unique,
				questionEl: el,
				questionText: el.textContent || '',
				answerText: '',
			};
			items.push(current);
			return;
		}

		if (current) {
			current.answerText += ` ${el.textContent || ''}`;
		}
	});

	return items;
}

export default function initFaqSearch() {
	const search = document.querySelector('[data-faq-search]');
	const list = document.querySelector('[data-faq-list]');
	if (!search || !list) return;

	const input = search.querySelector('.live-search__input');
	const results = search.querySelector('.live-search__results');
	if (!input || !results) return;

	const items = buildItems(list);
	const noResultsText = input.dataset.noResults || 'No matching questions';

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
				normalize(item.questionText).includes(normalizedQuery) ||
				normalize(item.answerText).includes(normalizedQuery)
		);

		results.innerHTML = '';

		if (matches.length === 0) {
			const li = document.createElement('li');
			li.className = 'faq-search__empty';
			li.textContent = noResultsText;
			results.appendChild(li);
			results.hidden = false;
			return;
		}

		matches.forEach((item) => {
			const li = document.createElement('li');
			const button = document.createElement('button');
			button.type = 'button';
			button.setAttribute('role', 'option');
			button.innerHTML = highlight(item.questionText, trimmed);
			button.addEventListener('click', () => {
				closeResults();
				input.value = '';
				item.questionEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
				item.questionEl.classList.add('is-highlighted');
				window.setTimeout(() => item.questionEl.classList.remove('is-highlighted'), 1600);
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
