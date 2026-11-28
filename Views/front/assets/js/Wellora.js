document.addEventListener('DOMContentLoaded', function () {

    /* 1. Pastille qui glisse sous le lien survolé */
    var nav = document.querySelector('.wellora-navbar .navbar-nav');
    if (nav) {
        var pill = document.createElement('span');
        pill.className = 'nav-pill';
        nav.appendChild(pill);

        var links = nav.querySelectorAll('.nav-link');
        var active = nav.querySelector('.nav-link.active');

        function moveTo(link) {
            if (!link || window.innerWidth < 992) { pill.style.opacity = 0; return; }
            pill.style.opacity = 1;
            pill.style.width = link.offsetWidth + 'px';
            pill.style.height = link.offsetHeight + 'px';
            var n = nav.getBoundingClientRect();
var l = link.getBoundingClientRect();
pill.style.transform =
    'translate(' + (l.left - n.left) + 'px,' + (l.top - n.top) + 'px)';
            links.forEach(function (l) {
                l.classList.toggle('is-under', l === link);
            });
        }

        links.forEach(function (link) {
            link.addEventListener('mouseenter', function () { moveTo(link); });
        });
        nav.addEventListener('mouseleave', function () { moveTo(active); });
        window.addEventListener('resize', function () { moveTo(active); });
        moveTo(active);
    }

    /* 2. Effet d'onde au clic sur les boutons */
    document.querySelectorAll('.btn-login, .btn-register, .wl-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var r = btn.getBoundingClientRect();
            var size = Math.max(r.width, r.height);
            var ripple = document.createElement('span');
            ripple.className = 'ripple';
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - r.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - r.top - size / 2) + 'px';
            btn.appendChild(ripple);
            setTimeout(function () { ripple.remove(); }, 600);
        });
    });

    /* 3. Barre qui rétrécit et prend une ombre au défilement */
    var bar = document.querySelector('.wellora-navbar');
    function onScroll() {
        if (bar) bar.classList.toggle('is-scrolled', window.scrollY > 10);
    }
    window.addEventListener('scroll', onScroll);
    onScroll();
});