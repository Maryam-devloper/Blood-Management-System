const form = document.getElementById("registerForm");

const roleOptions = document.querySelectorAll(
    'input[name="role"]'
);

const donorFields = document.getElementById("donorFields");
const bloodGroup = document.getElementById("blood_group");
const consent = document.getElementById("consent");

// Show or hide donor fields based on selected role
function updateRoleFields() {

    const selectedRole = document.querySelector(
        'input[name="role"]:checked'
    ).value;

    if (selectedRole === "donor") {
        donorFields.hidden = false;
        bloodGroup.required = true;
        consent.required = true;
    } else {
        donorFields.hidden = true;
        bloodGroup.required = false;
        consent.required = false;

        bloodGroup.value = "";
        consent.checked = false;
    }
}

// Run whenever the user changes their role
roleOptions.forEach(function(option) {
    option.addEventListener("change", updateRoleFields);
});

// Set initial visibility
updateRoleFields();

// Submit registration form
form.addEventListener("submit", async function(event) {

    event.preventDefault();

    const selectedRole = document.querySelector(
        'input[name="role"]:checked'
    ).value;

    const donorData = {
        full_name: document.getElementById("full_name").value.trim(),
        email: document.getElementById("email").value.trim(),
        password: document.getElementById("password").value,
        phone: document.getElementById("phone").value.trim(),
        city: document.getElementById("city").value,
        role: selectedRole,
        blood_group: selectedRole === "donor"
            ? bloodGroup.value
            : "",
        consent: selectedRole === "donor"
            ? consent.checked
            : false
    };

    const message = document.getElementById("message");

    message.textContent = "Registering...";
    message.style.color = "black";

    try {

        const response = await fetch("php/register.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(donorData)
        });

        const result = await response.json();

        message.textContent = result.message;

        if (result.success) {
            message.style.color = "green";
            form.reset();
            updateRoleFields();
        } else {
            message.style.color = "red";
        }

    } catch (error) {

        message.textContent =
            "Something went wrong. Please try again.";

        message.style.color = "red";
        console.error(error);
    }

});