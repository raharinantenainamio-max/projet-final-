document.addEventListener('DOMContentLoaded', function () {
    var department = document.querySelector('select[name="departement_id"]');
    var pathway = document.querySelector('select[name="parcours_id"]');
    if (!department || !pathway) return;

    function filterPathways() {
        var selectedDepartment = department.value;
        Array.prototype.forEach.call(pathway.options, function (option) {
            if (!option.dataset.department) return;
            option.hidden = selectedDepartment !== '' && option.dataset.department !== selectedDepartment;
            option.disabled = option.hidden;
        });
        var selected = pathway.options[pathway.selectedIndex];
        if (selected && selected.dataset.department && selected.dataset.department !== selectedDepartment) {
            pathway.value = '';
        }
    }

    department.addEventListener('change', filterPathways);
    filterPathways();
});
