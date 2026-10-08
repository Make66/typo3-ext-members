/**
 * Members (Hochschullehre) directory - client-side rendering & filtering.
 *
 * Mirrors EXT:coaches' coachesController.js technique: the server only ships
 * flat JSON data islands (#data-members + one grouped-by-parent-category-title
 * JSON island per taxonomy); all card rendering and filtering happens here,
 * client-side, via data-hidden attribute toggling. No framework, no build step.
 *
 * Three independent category taxonomies (degreeProgram/areasOfTeaching/expertise)
 * are filtered as three separate, AND-combined Bootstrap dropdowns, built the
 * same "grouped by parent title" way as coaches' single category dropdown.
 */
(function () {
    'use strict';

    var STORAGE_KEY = 'members.filter';
    var STORAGE_VERSION = 1;
    var TAXONOMIES = ['degreeProgram', 'areasOfTeaching', 'expertise'];
    var GENDERS = ['female', 'male', 'diverse'];

    function readJson(id) {
        var el = document.getElementById(id);
        if (!el) {
            return null;
        }
        try {
            return JSON.parse(el.textContent);
        } catch (e) {
            return null;
        }
    }

    function loadState() {
        try {
            var stored = JSON.parse(localStorage.getItem(STORAGE_KEY));
            if (stored && stored.v === STORAGE_VERSION) {
                return stored;
            }
        } catch (e) {
            // ignore malformed storage
        }
        return { v: STORAGE_VERSION, name: '', degreeProgram: '', areasOfTeaching: '', expertise: '', gender: '' };
    }

    function saveState(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (e) {
            // ignore (private mode / storage full)
        }
    }

    function memberCard(member, layout) {
        var card = document.createElement('div');
        card.className = 'members-card';
        card.dataset.uid = String(member.uid);
        card.dataset.name = (member.firstName + ' ' + member.lastName).toLowerCase();
        card.dataset.degreeProgram = JSON.stringify(member.degreeProgramIds || []);
        card.dataset.areasOfTeaching = JSON.stringify(member.areasOfTeachingIds || []);
        card.dataset.expertise = JSON.stringify(member.expertiseIds || []);
        card.dataset.gender = member.gender || '';

        // "academy" layout (settings.layout, e.g. IAE fellows): position + institution instead of
        // the Hochschullehre role/institute pair.
        var subtitle = layout === 'academy'
            ? [member.denomination, member.highschool].filter(Boolean).join(', ')
            : [member.role, member.institut || member.highschool].filter(Boolean).join(' – ');
        var image = member.imageUrl
            ? '<img class="members-card-image" src="' + escapeHtml(member.imageUrl) + '" alt="" loading="lazy" />'
            : '<span class="members-card-image members-card-image-placeholder" aria-hidden="true"></span>';

        card.innerHTML =
            '<a class="members-card-link" href="' + member.showUrl + '">' +
            image +
            '<h3 class="members-card-name">' + escapeHtml(member.firstName + ' ' + member.lastName) + '</h3>' +
            (subtitle ? '<p class="members-card-subtitle">' + escapeHtml(subtitle) + '</p>' : '') +
            '</a>';

        return card;
    }

    function escapeHtml(value) {
        var div = document.createElement('div');
        div.textContent = value || '';
        return div.innerHTML;
    }

    function renderCards(container, members, layout) {
        var fragment = document.createDocumentFragment();
        members.forEach(function (member) {
            fragment.appendChild(memberCard(member, layout));
        });
        container.innerHTML = '';
        container.appendChild(fragment);
    }

    function buildDropdown(container, taxonomyKey, groupedCategories) {
        if (!container) {
            return;
        }
        var label = container.dataset.label || '';

        // Every category here shares the same configured taxonomy root (members.*Parent),
        // so grouping by parent title would always produce exactly one, redundant group -
        // flatten into a single alphabetical list instead of showing that group as a header.
        var categories = [];
        Object.keys(groupedCategories).forEach(function (groupTitle) {
            categories = categories.concat(groupedCategories[groupTitle]);
        });
        categories.sort(function (a, b) {
            return a.title.localeCompare(b.title);
        });

        var html = '<div class="dropdown members-filter-dropdown-inner">' +
            '<button class="members-filter-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">' +
            '<span class="members-filter-dropdown-current">' + escapeHtml(label) + '</span>' +
            '</button>' +
            '<ul class="dropdown-menu">' +
            '<li><a class="dropdown-item" href="#" data-taxonomy="' + taxonomyKey + '" data-cat="">' + escapeHtml(label) + '</a></li>';

        categories.forEach(function (category) {
            html += '<li><a class="dropdown-item" href="#" data-taxonomy="' + taxonomyKey + '" data-cat="' + category.uid + '">' +
                escapeHtml(category.title) + '</a></li>';
        });

        html += '</ul></div>';
        container.innerHTML = html;
    }

    function buildGenderFilter(container, labels) {
        if (!container) {
            return;
        }
        var html = '';
        GENDERS.forEach(function (gender) {
            html += '<button type="button" class="members-filter-gender-btn" data-gender="' + gender + '">' +
                escapeHtml(labels[gender] || gender) + '</button>';
        });
        container.innerHTML = html;
    }

    function applyFilters(state, genderFilterEnabled) {
        var cards = document.querySelectorAll('.members-card');
        var visibleCount = 0;
        var nameNeedle = (state.name || '').trim().toLowerCase();

        cards.forEach(function (card) {
            var visible = true;

            if (nameNeedle && card.dataset.name.indexOf(nameNeedle) === -1) {
                visible = false;
            }
            TAXONOMIES.forEach(function (taxonomy) {
                if (visible && state[taxonomy]) {
                    var ids = JSON.parse(card.dataset[taxonomy] || '[]');
                    if (ids.indexOf(parseInt(state[taxonomy], 10)) === -1) {
                        visible = false;
                    }
                }
            });
            if (visible && genderFilterEnabled && state.gender && card.dataset.gender !== state.gender) {
                visible = false;
            }

            if (visible) {
                card.removeAttribute('data-hidden');
                visibleCount++;
            } else {
                card.setAttribute('data-hidden', '');
            }
        });

        var counter = document.getElementById('members-filter-counter');
        if (counter) {
            counter.textContent = String(visibleCount);
        }
        var noData = document.getElementById('members-filter-no-data');
        if (noData) {
            noData.hidden = visibleCount !== 0;
        }

        updateDropdownLabels(state);
        updateGenderButtons(state, genderFilterEnabled);
    }

    function updateDropdownLabels(state) {
        TAXONOMIES.forEach(function (taxonomy) {
            var container = document.querySelector('.members-filter-dropdown[data-taxonomy="' + taxonomy + '"]');
            if (!container) {
                return;
            }
            var current = container.querySelector('.members-filter-dropdown-current');
            if (!current) {
                return;
            }

            container.querySelectorAll('.dropdown-item').forEach(function (item) {
                item.classList.toggle('active', !!state[taxonomy] && item.dataset.cat === state[taxonomy]);
            });

            if (state[taxonomy]) {
                var selected = container.querySelector('.dropdown-item[data-cat="' + state[taxonomy] + '"]');
                current.textContent = selected ? selected.textContent : container.dataset.label;
            } else {
                current.textContent = container.dataset.label;
            }
        });
    }

    function updateGenderButtons(state, genderFilterEnabled) {
        if (!genderFilterEnabled) {
            return;
        }
        document.querySelectorAll('.members-filter-gender-btn').forEach(function (button) {
            button.classList.toggle('active', button.dataset.gender === state.gender);
        });
    }

    function bindEvents(state, genderFilterEnabled) {
        var filters = document.querySelector('.members-filters');
        if (!filters) {
            return;
        }

        var nameInput = document.getElementById('members-filter-name');
        if (nameInput) {
            nameInput.value = state.name || '';
            nameInput.addEventListener('input', function () {
                state.name = nameInput.value;
                saveState(state);
                applyFilters(state, genderFilterEnabled);
            });
        }

        filters.addEventListener('click', function (event) {
            var categoryLink = event.target.closest('.dropdown-item[data-taxonomy]');
            if (categoryLink) {
                event.preventDefault();
                state[categoryLink.dataset.taxonomy] = categoryLink.dataset.cat || '';
                saveState(state);
                applyFilters(state, genderFilterEnabled);
                return;
            }

            var genderButton = event.target.closest('.members-filter-gender-btn');
            if (genderButton) {
                state.gender = state.gender === genderButton.dataset.gender ? '' : genderButton.dataset.gender;
                saveState(state);
                applyFilters(state, genderFilterEnabled);
                return;
            }

            if (event.target.closest('#members-filter-reset')) {
                state.name = '';
                state.degreeProgram = '';
                state.areasOfTeaching = '';
                state.expertise = '';
                state.gender = '';
                if (nameInput) {
                    nameInput.value = '';
                }
                saveState(state);
                applyFilters(state, genderFilterEnabled);
            }
        });
    }

    function init() {
        var listContainer = document.getElementById('members-list');
        if (!listContainer) {
            return;
        }

        var members = readJson('data-members') || [];
        var categories = {
            degreeProgram: readJson('data-categories-degree-program') || {},
            areasOfTeaching: readJson('data-categories-areas-of-teaching') || {},
            expertise: readJson('data-categories-expertise') || {}
        };

        var pluginEl = document.querySelector('.members-plugin');
        var genderFilterEnabled = !!pluginEl && pluginEl.dataset.showGenderFilter === '1';

        var layout = (pluginEl && pluginEl.dataset.layout) || 'default';
        if (layout === 'academy') {
            members.sort(function (a, b) {
                return (a.lastName + ' ' + a.firstName).localeCompare(b.lastName + ' ' + b.firstName);
            });
        }
        renderCards(listContainer, members, layout);

        TAXONOMIES.forEach(function (taxonomy) {
            var kebab = taxonomy.replace(/([A-Z])/g, '-$1').toLowerCase();
            var container = document.getElementById('members-filter-' + kebab);
            buildDropdown(container, taxonomy, categories[taxonomy]);
        });

        if (genderFilterEnabled) {
            buildGenderFilter(document.getElementById('members-filter-gender'), {
                female: (pluginEl.dataset.genderFemale || 'Weiblich'),
                male: (pluginEl.dataset.genderMale || 'Männlich'),
                diverse: (pluginEl.dataset.genderDiverse || 'Divers')
            });
        }

        var state = loadState();
        bindEvents(state, genderFilterEnabled);
        applyFilters(state, genderFilterEnabled);
    }

    if (document.readyState !== 'loading') {
        init();
    } else {
        document.addEventListener('DOMContentLoaded', init);
    }
})();
