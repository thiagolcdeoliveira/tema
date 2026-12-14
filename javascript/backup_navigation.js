(function() {
    'use strict';
    function init() {
        var form = document.querySelector('form.mform:has([name="stage"])');
        if (!form) { return; }
        var next = form.querySelector('[name="submitbutton"]');
        if (!next) { return; }
        var root = next.closest('.felement');
        if (!root || root.querySelector('[data-minerva-backup-actions]')) { return; }
        var stage = Number(form.querySelector('[name="stage"]').value);
        var previous = form.querySelector('[name="previous"]');
        var cancel = form.querySelector('[name="cancel"]');
        var skip = form.querySelector('[name="oneclickbackup"]');
        var bar = document.createElement('div');
        bar.dataset.minervaBackupActions = '';
        function arrow(control, symbol, fallback) {
            if (!control) {
                control = document.createElement('button');
                control.type = 'button';
                control.disabled = true;
                control.className = 'btn btn-secondary';
            }
            var label = control.value || fallback;
            control.setAttribute('aria-label', label);
            control.title = label;
            control.classList.add('minerva-backup-arrow');
            if (control.tagName === 'INPUT') { control.value = symbol; }
            else { control.textContent = symbol; }
            return control;
        }
        bar.appendChild(arrow(previous, '<', 'Voltar'));
        bar.appendChild(arrow(stage < 4 ? next : null, '>', 'Próximo'));
        if (cancel) { bar.appendChild(cancel); }
        if (skip) {
            skip.classList.add('minerva-backup-final');
            bar.appendChild(skip);
        } else if (stage >= 4) {
            // Keep the explicit execution label: this action creates the backup.
            next.classList.add('minerva-backup-final');
            bar.appendChild(next);
        }
        root.replaceChildren(bar);
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init, {once: true}); }
    else { init(); }
}());
