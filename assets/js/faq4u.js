document.addEventListener('DOMContentLoaded', () => {
	const containers = document.querySelectorAll('.faq4u-container');
	if (!containers.length) return;

	containers.forEach((container) => {
		const catButtons = container.querySelectorAll('.faq4u-cat-pill');
		const searchInput = container.querySelector('.faq4u-search-input');
		const sections = Array.from(container.querySelectorAll('.faq4u-section'));
		const allItems = Array.from(container.querySelectorAll('.faq4u-item'));
		const emptyState = container.querySelector('.faq4u-empty-state');

		let activeCat = 'all';
		let searchQuery = '';

		function filterFaqs() {
			let totalVisibleItems = 0;

			sections.forEach((section) => {
				const sectionCat = section.dataset.sectionCat || '';
				const matchesCat = activeCat === 'all' || sectionCat === activeCat;

				if (!matchesCat) {
					section.hidden = true;
					return;
				}

				const items = Array.from(section.querySelectorAll('.faq4u-item'));
				let visibleInSection = 0;

				items.forEach((item) => {
					const haystack = item.dataset.search || '';
					const matchesSearch = !searchQuery || haystack.includes(searchQuery);
					item.hidden = !matchesSearch;

					if (matchesSearch) {
						// Auto-open matching items when actively searching
						if (searchQuery.length >= 2) {
							item.open = true;
						}
						visibleInSection++;
						totalVisibleItems++;
					}
				});

				section.hidden = visibleInSection === 0;
			});

			if (emptyState) {
				emptyState.hidden = totalVisibleItems > 0;
			}
		}

		// Category filter pills
		catButtons.forEach((btn) => {
			btn.addEventListener('click', () => {
				catButtons.forEach((b) => b.classList.remove('is-active'));
				btn.classList.add('is-active');
				activeCat = btn.dataset.faqCat || 'all';
				filterFaqs();
			});
		});

		// Live keyword search
		if (searchInput) {
			searchInput.addEventListener('input', (e) => {
				searchQuery = e.target.value.trim().toLowerCase();
				filterFaqs();
			});
		}

		// Expand All / Collapse All visible items
		container.addEventListener('click', (e) => {
			const actionBtn = e.target.closest('[data-faq-action]');
			if (actionBtn) {
				const action = actionBtn.dataset.faqAction;
				const shouldOpen = action === 'expand-all';
				allItems.forEach((item) => {
					if (!item.hidden && !item.closest('.faq4u-section')?.hidden) {
						item.open = shouldOpen;
					}
				});
				return;
			}

			// Copy direct deep-link to clipboard
			const copyLink = e.target.closest('[data-copy-link]');
			if (copyLink && navigator.clipboard) {
				e.preventDefault();
				const hash = copyLink.dataset.copyLink || '';
				const fullUrl = `${window.location.origin}${window.location.pathname}${hash}`;
				navigator.clipboard.writeText(fullUrl).then(() => {
					const orig = copyLink.textContent;
					copyLink.textContent = '✓ Link copied';
					setTimeout(() => {
						copyLink.textContent = orig;
					}, 1500);
				});
			}
		});
	});

	// Deep-link support: open matching <details> if URL has a #faq-... hash
	function openFromHash() {
		const hash = window.location.hash;
		if (!hash || !hash.startsWith('#faq-')) return;
		const target = document.querySelector(hash);
		if (target && target.tagName === 'DETAILS') {
			target.open = true;
			target.scrollIntoView({ behavior: 'smooth', block: 'center' });
		}
	}

	openFromHash();
	window.addEventListener('hashchange', openFromHash);
});