<footer class="admin-footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0 text-muted">&copy; {{ date('Y') }} UniAttend &middot; University Attendance Management</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0 text-muted">Active session: {{ config('app.name', 'UniAttend') }}</p>
            </div>
        </div>
    </div>
</footer>