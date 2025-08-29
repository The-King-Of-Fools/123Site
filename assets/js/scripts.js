$('#service_id').change(function() {
    let service_id = $(this).val();
    if (service_id) {
        $.ajax({
            url: "<?= site_url('workshop/get_masters') ?>",
            method: "POST",
            data: { service_id: service_id },
            dataType: "json", // Указываем, что ждём JSON
            success: function(masters) {
                $('#master_id').empty().append('<option value="">-- Выберите мастера --</option>');
                if (masters.length > 0) {
                    masters.forEach(function(master) {
                        $('#master_id').append(`<option value="${master.ID_MAS}">${master.NAME_F}</option>`);
                    });
                    $('#master_id').prop('disabled', false); // Разблокируем поле
                } else {
                    $('#master_id').prop('disabled', true); // Если мастеров нет
                }
            },
            error: function(xhr, status, error) {
                console.error("Ошибка AJAX:", error);
            }
        });
    } else {
        $('#master_id').empty().append('<option value="">-- Сначала выберите услугу --</option>');
    }
});