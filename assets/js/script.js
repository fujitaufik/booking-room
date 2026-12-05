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
