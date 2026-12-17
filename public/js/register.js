/* التسجيل والتواصل — the inquiry and registration forms (.wa-form): after checking the
   fields, sending opens WhatsApp with the data filled in (partials/wa-form.blade.php). */
(function () {
  'use strict';

  function fieldsOf(form) {
    return Array.prototype.slice.call(form.querySelectorAll('[data-key]'));
  }

  function check(input) {
    var good = input.value.trim().length >= (parseInt(input.getAttribute('data-min'), 10) || 1);
    var errEl = document.getElementById(input.getAttribute('aria-describedby'));
    input.closest('.field').classList.toggle('has-error', !good);
    input.setAttribute('aria-invalid', String(!good));
    if (errEl) errEl.textContent = good ? '' : input.getAttribute('data-err');
    return good;
  }

  Array.prototype.forEach.call(document.querySelectorAll('form.wa-form'), function (form) {
    fieldsOf(form).forEach(function (input) {
      input.addEventListener('blur', function () { check(input); });
      input.addEventListener('input', function () {
        if (input.closest('.field').classList.contains('has-error')) check(input);
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var firstBad = null;
      fieldsOf(form).forEach(function (input) {
        if (!check(input) && !firstBad) firstBad = input;
      });
      if (firstBad) { firstBad.focus(); return; }

      var wa = form.getAttribute('data-wa');
      if (!wa) return;
      var details = fieldsOf(form).map(function (input) {
        return input.getAttribute('data-key') + ': ' + input.value.trim();
      }).join('\n');
      var text = form.getAttribute('data-intro') + '\n\n' + details;
      var url = 'https://wa.me/' + wa + '?text=' + encodeURIComponent(text);
      // Phones and tablets: open the WhatsApp app directly. Computers: WhatsApp in a new tab,
      // or in this tab if the browser blocks new tabs.
      var touch = window.matchMedia && matchMedia('(hover: none) and (pointer: coarse)').matches;
      var tab = touch ? null : window.open(url, '_blank');
      if (tab) tab.opener = null; else window.location.href = url;
    });
  });

  /* #faq deep link (e.g. from the footer): open the first answer and scroll */
  var faq = document.getElementById('faq');
  if (faq && location.hash === '#faq') {
    var first = faq.querySelector('details');
    if (first) first.open = true;
  }
})();
