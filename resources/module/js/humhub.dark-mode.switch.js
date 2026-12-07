humhub.module('dark-mode.switch', function (module, require, $) {
    const client = require('client');

    const darkQuery = window.matchMedia('(prefers-color-scheme: dark)');
    let mode = null;

    // Added after the listener of the core head script, so it runs last and keeps the chosen mode
    const apply = function () {
        if (mode === null) {
            return;
        }
        const dark = mode === 'system' ? darkQuery.matches : mode === 'dark';
        document.documentElement.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
    };
    darkQuery.addEventListener('change', apply);

    // Dropdown in top bar
    const switchMode = function (evt) {
        mode = evt.$trigger.data('mode');
        apply();

        $('.dark-mode .dropdown-item').removeClass('active').removeAttr('aria-current');
        evt.$trigger.addClass('active').attr('aria-current', 'true');

        client.post(evt.url, {data: {mode: mode}}).catch(function (e) {
            module.log.error(e, true);
        });
    };

    module.export({
        switchMode: switchMode
    });
});
