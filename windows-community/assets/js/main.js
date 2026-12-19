// เปิด/ปิดเมนูบนมือถือ
(function () {
  var btn = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      nav.classList.toggle('open');
    });
  }
  // ซ่อนข้อความแจ้งเตือนอัตโนมัติ
  var f = document.querySelector('.flash');
  if (f) setTimeout(function () { f.style.display = 'none'; }, 6000);
  // ยืนยันก่อนลบ
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('submit', function (ev) {
      if (!confirm(el.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });
})();
