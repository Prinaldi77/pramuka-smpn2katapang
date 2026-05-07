</div><!-- end admin-main -->
</div><!-- end admin-content -->
</div><!-- end admin-layout -->
<script>
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 4000);
});
</script>
</body>
</html>
