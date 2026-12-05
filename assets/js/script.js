// N3 Stay - menu mobile (hamburger)
document.addEventListener('DOMContentLoaded', function () {
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('main-nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('nav-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.innerHTML = open ? '&times;' : '&#9776;';
    });
    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        nav.classList.remove('nav-open');
        btn.setAttribute('aria-expanded', 'false');
        btn.innerHTML = '&#9776;';
      }
    });
  }
});

// N3 Stay - validasi ringan tanggal
document.addEventListener('DOMContentLoaded', function () {
  var ci = document.querySelector('input[name="check_in"]');
  var co = document.querySelector('input[name="check_out"]');
  if (ci && co) {
    ci.addEventListener('change', function () {
      if (ci.value) {
        var d = new Date(ci.value);
        d.setDate(d.getDate() + 1);
        co.min = d.toISOString().split('T')[0];
        if (co.value && co.value <= ci.value) co.value = co.min;
      }
    });
  }
});
