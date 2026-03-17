document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const errorBox = document.getElementById('error-message');

    loginForm.addEventListener('submit', (e) => {
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value.trim();
        let errors = [];

        // Validación simple de formato [cite: 100]
        if (!email || !password) {
            errors.push("Todos los campos son obligatorios.");
        } else if (!/\S+@\S+\.\S+/.test(email)) {
            errors.push("El formato del correo no es válido.");
        }

        if (errors.length > 0) {
            e.preventDefault(); // Detiene el envío del formulario [cite: 101]
            errorBox.textContent = errors.join(" ");
            errorBox.style.display = 'block';
            errorBox.style.color = 'red';
        }
    });
});