/**
 * contact form.
 */

(function () {
  'use strict';

  if (typeof blackgoldContact === 'undefined') {
    return;
  }

  var form = document.getElementById('contact-form');

  if (!form) {
    return;
  }

  var status = form.querySelector('.blackgold-contact-form__status');
  var submit = form.querySelector('.blackgold-contact-form__submit');
  var originalLabel = submit ? submit.textContent : '';

  var TONE = {
    success: 'border border-accent/40 bg-accent/10 text-accent',
    error: 'border border-red-400/40 bg-red-400/10 text-red-200',
  };

  /**
   * Show a status message above the form.
   */
  function showStatus(message, tone) {
    if (!status) {
      return;
    }

    status.className =
      'blackgold-contact-form__status mb-5 rounded-xl px-4 py-3 text-sm ' +
      (TONE[tone] || TONE.error);
    status.textContent = message;
  }

  /**
   * Clear every inline field error.
   */
  function clearErrors() {
    var nodes = form.querySelectorAll('.blackgold-field-error');

    Array.prototype.forEach.call(nodes, function (node) {
      node.textContent = '';
      node.hidden = true;

      var field = form.querySelector(
        '[aria-describedby="' + node.id + '"]'
      );

      if (field) {
        field.removeAttribute('aria-invalid');
      }
    });
  }

  function showErrors(fields) {
    var firstField = null;

    Object.keys(fields).forEach(function (name) {
      var node = document.getElementById('blackgold-error-' + name);

      if (!node) {
        return;
      }

      node.textContent = fields[name];
      node.hidden = false;

      var field = form.querySelector('[name="' + name + '"]');

      if (field) {
        field.setAttribute('aria-invalid', 'true');

        if (!firstField) {
          firstField = field;
        }
      }
    });

    if (firstField) {
      firstField.focus();
    }
  }

  /**
   * Set the form's pending state.
   */
  function setPending(pending) {
    if (!submit) {
      return;
    }

    submit.disabled = pending;
    submit.textContent = pending ? blackgoldContact.sending : originalLabel;
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    clearErrors();
    setPending(true);

    var data = new FormData(form);
    var payload = {
      name: data.get('name') || '',
      email: data.get('email') || '',
      type: data.get('type') || '',
      budget: data.get('budget') || '',
      message: data.get('message') || '',
      website: data.get('website') || '',
    };

    window
      .fetch(blackgoldContact.endpoint, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': blackgoldContact.nonce,
        },
        body: JSON.stringify(payload),
      })
      .then(function (response) {
        return response.json().then(function (body) {
          return { ok: response.ok, body: body };
        });
      })
      .then(function (result) {
        setPending(false);

        if (result.ok) {
          form.reset();
          showStatus(
            result.body.message || blackgoldContact.success,
            'success'
          );
          return;
        }

        var fields =
          result.body && result.body.data && result.body.data.fields;

        if (fields) {
          showErrors(fields);
        }

        showStatus(result.body.message || blackgoldContact.error, 'error');
      })
      .catch(function () {
        setPending(false);
        showStatus(blackgoldContact.error, 'error');
      });
  });
})();
