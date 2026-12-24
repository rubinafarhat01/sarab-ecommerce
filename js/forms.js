// Sends the reservation, contact and newsletter forms to submit.php (the existing success messages in main.js keep working).
(function () {
  function send(type, data) {
    var fd = new FormData();
    fd.append('type', type);
    Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    fetch('submit.php', { method: 'POST', body: fd }).catch(function () {});
  }
  function collect(box) {
    var d = {};
    box.querySelectorAll('[name]').forEach(function (el) { d[el.name] = el.value.trim(); });
    return d;
  }
  var rb = document.getElementById('resBtn');
  if (rb) rb.addEventListener('click', function () {
    var d = collect(rb.closest('.fcard'));
    if (d.name && d.phone && d.email && d.date) send('reservation', d);
  });
  var cb = document.getElementById('ctcBtn');
  if (cb) cb.addEventListener('click', function () {
    var d = collect(cb.closest('.fcard'));
    if (d.name && d.email && d.message) send('contact', d);
  });
  var nb = document.getElementById('nlBtn'), ne = document.getElementById('nlEmail');
  if (nb && ne) nb.addEventListener('click', function () {
    if (ne.value.indexOf('@') > 0) send('newsletter', { email: ne.value.trim() });
  });
})();
