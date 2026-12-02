        </div>
        <!-- Page Content End -->
    </div>
    <!-- Main Wrapper End -->

    <!-- Global Scripts -->
    <?php if(isset($use_editor) && $use_editor): ?>
    <!-- CKEditor Rich Text Editor -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
      if (document.getElementById('editor_content')) {
          CKEDITOR.replace('editor_content', {
              height: 300,
              removeButtons: 'PasteFromWord',
              versionCheck: false
          });
      }
    </script>
    <?php endif; ?>
    <!-- Sidebar Search Instant Filter Script -->
    <script>
    (function() {
        const searchInput = document.getElementById('adminSidebarSearch');
        const clearBtn = document.getElementById('clearSidebarSearch');
        const countBadge = document.getElementById('sidebarSearchCount');
        const menu = document.getElementById('adminSidebarMenu');

        if (!searchInput || !menu) return;

        window.clearAdminSearch = function() {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
        };

        searchInput.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            const items = menu.querySelectorAll('li');
            let matchCount = 0;

            if (clearBtn) {
                clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';
            }

            items.forEach(function(li) {
                const text = li.textContent.trim().toLowerCase();
                if (query === '' || text.indexOf(query) !== -1) {
                    li.style.display = '';
                    matchCount++;
                } else {
                    li.style.display = 'none';
                }
            });

            if (countBadge) {
                if (query.length > 0) {
                    countBadge.style.display = 'block';
                    countBadge.textContent = matchCount + ' tool' + (matchCount === 1 ? '' : 's') + ' found';
                } else {
                    countBadge.style.display = 'none';
                }
            }
        });
    })();
    </script>
</body>
</html>
