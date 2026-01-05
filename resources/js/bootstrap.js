import $ from 'jquery';
window.$ = window.jQuery = $;
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF setup (IMPORTANT)

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content'),
        'Accept': 'application/json'
    }
});

window.App = {
    clearErrors(form) {
        $(form).find('.is-invalid').removeClass('is-invalid');
        $(form).find('.invalid-feedback').text('');
    },

    showErrors(form, errors) {
        $.each(errors, function (field, messages) {
            const input = $(form).find(`[name="${field}"]`);
            input.addClass('is-invalid');
            input.closest('.mb-3').find('.invalid-feedback').text(messages[0]);
        });
    },

    // Button state helpers

    setButtonLoading(button, text = 'Please wait...') {
        button.data('original-text', button.html());
        button.prop('disabled', true);
        button.html(text);
    },

    resetButton(button) {
        button.prop('disabled', false);
        button.html(button.data('original-text'));
    },

    notify(message) {
        alert(message); // replace later with toast if needed
    }
};

