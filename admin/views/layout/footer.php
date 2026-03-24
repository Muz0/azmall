<?php if (!$isGuest): ?>
        </main>
    </div>
<?php else: ?>
    </main>
<?php endif; ?>

    <!-- ✅ Load TinyMCE first -->
    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- ✅ Then your custom script -->
    <script src="<?= htmlspecialchars(base_url('assets/js/admin.js')) ?>"></script>
</body>
</html>
