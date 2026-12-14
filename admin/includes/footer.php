        </section>
    </main>
</div>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}
// Confirm before any delete form is submitted
document.querySelectorAll('form.delete-form').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
        if (!confirm('Are you sure you want to delete this record? This cannot be undone.')) ev.preventDefault();
    });
});
// Auto-hide success alerts
setTimeout(function () {
    document.querySelectorAll('.alert-success').forEach(function (a) { a.style.opacity = '0'; setTimeout(function(){ a.remove(); }, 400); });
}, 4000);
</script>
</body>
</html>
