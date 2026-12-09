/** TK Pembina — JavaScript halaman Operator: konfirmasi hapus dan pratinjau foto sebelum diunggah. */
(function () {
  'use strict';
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
  });
  $$('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var f = inp.files[0], box = inp.previousElementSibling; if (!f || !box) return;
      var r = new FileReader();
      r.onload = function () { box.innerHTML = '<img alt="Pratinjau foto" src="' + r.result + '">'; };
      r.readAsDataURL(f);
    });
  });
})();
