        </main>
    </div>
</div>
<script>
    (function() {
        var shell = document.querySelector('.admin-shell');
        var toggle = document.querySelector('.sidebar-toggle');
        if (!shell || !toggle) return;

        function updateState(collapsed) {
            if (collapsed) {
                shell.classList.add('sidebar-collapsed');
                toggle.textContent = '»';
            } else {
                shell.classList.remove('sidebar-collapsed');
                toggle.textContent = '«';
            }
            localStorage.setItem('sidebarCollapsed', collapsed ? 'true' : 'false');
        }

        var persisted = localStorage.getItem('sidebarCollapsed') === 'true';
        updateState(persisted);

        toggle.addEventListener('click', function() {
            updateState(!shell.classList.contains('sidebar-collapsed'));
        });
    })();
</script>
</body>
</html>
