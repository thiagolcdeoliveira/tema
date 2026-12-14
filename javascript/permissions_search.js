// Native search labels remain available to assistive technology.
(function() {
    'use strict';
    function prepareSearch() {
        ['permissionscapabilitysearch', 'reportuser_searchtext'].forEach(function(id) {
            var input = document.getElementById(id);
            var label = document.querySelector('label[for="' + id + '"]');
            if (!input || !label) { return; }
            input.placeholder = label.textContent.trim();
            label.classList.add('minerva-placeholder-label');
        });
    }
    function init() {
        prepareSearch();
        var main = document.getElementById('region-main');
        if (main) {
            // Moodle inserts these search controls after the initial render.
            new MutationObserver(prepareSearch).observe(main, {childList: true, subtree: true});
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, {once: true});
    } else {
        init();
    }
}());
