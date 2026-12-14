// Preserve the site's selected appearance in Moodle's standalone grading app.
(function() {
    function syncEditors() {
        var dark = document.documentElement.dataset.minervaTheme === 'dark';
        document.querySelectorAll('.tox-edit-area__iframe').forEach(function(frame) {
            try {
                var doc = frame.contentDocument;
                if (!doc || !doc.head) { return; }
                doc.documentElement.dataset.minervaEditorTheme = dark ? 'dark' : 'light';
                if (!doc.getElementById('minerva-grader-editor')) {
                    var style = doc.createElement('style');
                    style.id = 'minerva-grader-editor';
                    style.textContent = 'html[data-minerva-editor-theme="dark"],html[data-minerva-editor-theme="dark"] body' +
                        '{background:#102a49!important;color:#e7efff!important}' +
                        'html[data-minerva-editor-theme="dark"] a{color:#80baff}' +
                        'html[data-minerva-editor-theme="dark"] td,html[data-minerva-editor-theme="dark"] th{border-color:#294363}';
                    doc.head.appendChild(style);
                }
            } catch (error) { /* Other-origin previews retain their own styles. */ }
        });
    }
    function applyAppearance() {
        var mode = 'light';
        try { mode = localStorage.getItem('minerva-theme') === 'dark' ? 'dark' : 'light'; } catch (error) {}
        document.documentElement.dataset.minervaTheme = mode;
        document.documentElement.dataset.bsTheme = mode;
        syncEditors();
    }
    window.addEventListener('storage', function(event) {
        if (event.key === 'minerva-theme') { applyAppearance(); }
    });
    document.addEventListener('load', function(event) {
        if (event.target.matches && event.target.matches('.tox-edit-area__iframe')) { syncEditors(); }
    }, true);
    new MutationObserver(function(changes) {
        if (changes.some(function(change) { return change.addedNodes.length > 0; })) { syncEditors(); }
    }).observe(document.body, {childList: true, subtree: true});
    applyAppearance();
}());
