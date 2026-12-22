function openBookingModal(tableId, tableName) {
    const modal = document.getElementById('bookingModal');
    if (!modal) return;
    document.getElementById('modalTableId').value = tableId;
    document.getElementById('modalTableName').textContent = tableName;
    modal.classList.remove('hidden');
}

function closeBookingModal() {
    const modal = document.getElementById('bookingModal');
    if (modal) modal.classList.add('hidden');
}

document.addEventListener('click', function (e) {
    const modal = document.getElementById('bookingModal');
    if (modal && e.target === modal) {
        closeBookingModal();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    // Keep end time after start time on search forms
    const startInputs = document.querySelectorAll('input[name="start_time"]');
    startInputs.forEach(function (start) {
        start.addEventListener('change', function () {
            const form = start.closest('form');
            const end = form ? form.querySelector('input[name="end_time"]') : null;
            if (end && end.value && end.value <= start.value) {
                const [h, m] = start.value.split(':').map(Number);
                const newHour = (h + 2) % 24;
                end.value = String(newHour).padStart(2, '0') + ':' + String(m).padStart(2, '0');
            }
        });
    });
});
