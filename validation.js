function validateForm(event) {
    const inputs = event.target.querySelectorAll('input[required], select[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = 'red';
        } else {
            input.style.borderColor = '#ccc';
        }
    });

    if (!isValid) {
        alert("Please complete all required fields correctly.");
        event.preventDefault();
    }
    return isValid;
}

document.addEventListener("DOMContentLoaded", () => {
    const forms = document.querySelectorAll("form");
    forms.forEach(form => form.addEventListener("submit", validateForm));
});