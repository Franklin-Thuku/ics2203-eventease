/**
 * EventEase - Live event search and category filtering
 */
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const categoryFilters = document.getElementById('categoryFilters');
    const eventGrid = document.getElementById('eventGrid');
    const resultsCount = document.getElementById('resultsCount');
    const noResults = document.getElementById('noResults');

    if (!eventGrid) return;

    const eventCards = Array.from(eventGrid.querySelectorAll('.event-card'));
    let activeCategory = 'All';

    function updateResults() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        eventCards.forEach((card) => {
            const category = card.dataset.category;
            const searchText = card.dataset.search || '';
            const matchesCategory = activeCategory === 'All' || category === activeCategory;
            const matchesSearch = query === '' || searchText.includes(query);
            const isVisible = matchesCategory && matchesSearch;

            card.classList.toggle('hidden', !isVisible);
            if (isVisible) visibleCount++;
        });

        if (resultsCount) {
            resultsCount.textContent = `${visibleCount} event(s) found`;
        }

        if (noResults) {
            noResults.classList.toggle('hidden', visibleCount > 0);
            eventGrid.classList.toggle('hidden', visibleCount === 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', updateResults);
    }

    if (categoryFilters) {
        categoryFilters.addEventListener('click', (event) => {
            const button = event.target.closest('.filter-btn');
            if (!button) return;

            categoryFilters.querySelectorAll('.filter-btn').forEach((btn) => {
                btn.classList.remove('active');
            });
            button.classList.add('active');
            activeCategory = button.dataset.category;
            updateResults();
        });
    }
});
