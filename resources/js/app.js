import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const bindCheckboxGroup = (toggleId, checkboxSelector) => {
        const toggle = document.getElementById(toggleId);
        const checkboxes = Array.from(document.querySelectorAll(checkboxSelector));

        if (!toggle || checkboxes.length === 0) {
            return;
        }

        const syncToggleState = () => {
            const checkedCount = checkboxes.filter((checkbox) => checkbox.checked).length;

            toggle.checked = checkedCount === checkboxes.length;
            toggle.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
        };

        toggle.addEventListener('change', () => {
            checkboxes.forEach((checkbox) => {
                checkbox.checked = toggle.checked;
            });

            syncToggleState();
        });

        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', syncToggleState);
        });

        syncToggleState();
    };

    const bindScrapeSourcePresets = () => {
        const form = document.getElementById('scrape-run-form');
        const sourceSelect = document.getElementById('scrape-source-select');

        if (!form || !sourceSelect) {
            return;
        }

        const presets = JSON.parse(form.dataset.sourcePresets || '{}');
        const fieldMap = {
            niche: document.getElementById('scrape-niche'),
            search_term: document.getElementById('scrape-search-term'),
            city: document.getElementById('scrape-city'),
            state: document.getElementById('scrape-state'),
            max_pages: document.getElementById('scrape-max-pages'),
            source_url: document.getElementById('scrape-source-url'),
        };

        sourceSelect.addEventListener('change', () => {
            const selectedPreset = presets[sourceSelect.value];

            if (!selectedPreset) {
                return;
            }

            Object.entries(fieldMap).forEach(([key, field]) => {
                if (!field || !(key in selectedPreset)) {
                    return;
                }

                field.value = selectedPreset[key];
            });
        });
    };

    bindCheckboxGroup('toggle-businesses', '.business-check');
    bindCheckboxGroup('toggle-scrape-runs', '.scrape-run-check');
    bindScrapeSourcePresets();
});
