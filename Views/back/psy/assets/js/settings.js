
document.addEventListener('DOMContentLoaded', function () {

    // Vérifier que app.js est chargé
    if (typeof utils === 'undefined') {
        console.error('app.js non chargé');
        return;
    }

    // Charger les données de démonstration
    utils.loadData();

    // Retour vers le Dashboard Admin
    const backBtn = document.getElementById('backBtn');

    if (backBtn) {
        backBtn.href = 'index.php?page=admin';
    }

    // Charger les paramètres enregistrés
    const settings = utils.getSettings() || {};

    const email = document.getElementById('emailNotifications');
    const sms = document.getElementById('smsNotifications');
    const reminder = document.getElementById('reminderNotifications');

    // Afficher les paramètres
    if (email && settings.emailNotifications !== undefined) {
        email.checked = settings.emailNotifications;
    }

    if (sms && settings.smsNotifications !== undefined) {
        sms.checked = settings.smsNotifications;
    }

    if (reminder && settings.reminderNotifications !== undefined) {
        reminder.checked = settings.reminderNotifications;
    }

    // Enregistrer les paramètres
    const saveBtn = document.getElementById('saveSettings');

    if (saveBtn) {
        saveBtn.addEventListener('click', function () {

            const newSettings = {
                emailNotifications: email ? email.checked : false,
                smsNotifications: sms ? sms.checked : false,
                reminderNotifications: reminder ? reminder.checked : false
            };

            utils.saveSettings(newSettings);

            if (typeof showToast === 'function') {
                showToast('Settings saved successfully!', 'success');
            } else {
                alert('Settings saved successfully!');
            }

        });
    }

});
