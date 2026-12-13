            </main>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('adminSidebar');
    var backdrop = document.getElementById('sidebarBackdrop');

    function setSidebar(open) {
        if (!sidebar) return;
        sidebar.classList.toggle('open', open);
        if (backdrop) backdrop.classList.toggle('show', open);
    }

    if (btn && sidebar) {
        btn.addEventListener('click', function () {
            setSidebar(!sidebar.classList.contains('open'));
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setSidebar(false);
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setSidebar(false);
    });

    // Wrap tables in .table-responsive if not already wrapped
    try {
        document.querySelectorAll('.content table').forEach(function (tbl) {
            if (!tbl.parentElement.classList.contains('table-responsive')) {
                var wrapper = document.createElement('div');
                wrapper.className = 'table-responsive';
                tbl.parentElement.insertBefore(wrapper, tbl);
                wrapper.appendChild(tbl);
            }
        });
    } catch (e) {
        console.warn('Table wrapping script error', e);
    }
});
</script>
</body>
</html>
