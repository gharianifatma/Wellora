
<!-- JavaScript commun -->


<!-- Dashboard Admin -->
<?php if (($currentPage ?? '') === 'admin'): ?>
    <script src="Views/back/psy/assets/js/dashboard.js"></script>
<?php endif; ?>

 <!-- Manage Doctors -->
<?php if (($currentPage ?? '') === 'manage-doctors'): ?>
    
    <script src="Views/back/psy/assets/js/manage-doctors.js"></script>

<?php endif; ?>

<!-- All Appointments -->
<?php if (($currentPage ?? '') === 'admin-all-appointments'): ?>
    <script src="Views/back/psy/assets/js/admin-all-appointments.js"></script>
<?php endif; ?>

<!-- Manage Schedules -->
<?php if (($currentPage ?? '') === 'manage-schedules'): ?>
    <script src="Views/back/psy/assets/js/manage-schedules.js"></script>
<?php endif; ?>

<?php if ($currentPage === "add-doctor"): ?><script src="Views/back/psy/assets/js/add-doctor.js"></script><?php endif; ?>
<!-- Settings -->
<?php if (($currentPage ?? '') === 'settings'): ?>
    <script src="Views/back/psy/assets/js/settings.js"></script>
<?php endif; ?>
