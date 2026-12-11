
const loginForm = document.getElementById("loginForm");

loginForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    const message = document.getElementById("message");
    const loginButton = document.getElementById("loginButton");

    message.textContent = "Checking your account...";
    message.style.color = "black";

    loginButton.disabled = true;

    try {

        const response = await fetch("php/login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        });

        const result = await response.json();

        if (result.success) {

            message.style.color = "green";
            message.textContent = result.message;

            // Redirect according to account role
            window.location.href = result.redirect;

        } else {

            message.style.color = "red";
            message.textContent = result.message;

        }

    } catch (error) {

        message.style.color = "red";
        message.textContent = "Unable to connect. Please try again.";

        console.error(error);

    } finally {

        loginButton.disabled = false;

    }

});
