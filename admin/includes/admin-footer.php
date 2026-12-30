</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('admSidebarToggle')?.addEventListener('click', () => {
  document.getElementById('admSidebar').classList.toggle('show');
});
</script>
<?php if (!empty($adminExtraScripts)) echo $adminExtraScripts; ?>
</body>
</html>
