
const requestForm = document.getElementById("requestForm");

requestForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const message = document.getElementById("message");
    const submitButton = document.getElementById("submitButton");

    const requestData = {
        patient_name: document.getElementById("patient_name").value.trim(),
        blood_group: document.getElementById("blood_group").value,
        city: document.getElementById("city").value,
        hospital_name: document.getElementById("hospital_name").value.trim(),
        hospital_address: document.getElementById("hospital_address").value.trim(),
        contact_number: document.getElementById("contact_number").value.trim(),
        units_required: document.getElementById("units_required").value,
        urgency: document.getElementById("urgency").value
    };

    message.textContent = "Submitting your request...";
    message.style.color = "black";
    submitButton.disabled = true;

    try {

        const response = await fetch("php/create_request.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(requestData)
        });

        const result = await response.json();

        if (result.success) {

            message.style.color = "green";
            message.textContent = result.message;

            requestForm.reset();

        } else {

            message.style.color = "red";
            message.textContent = result.message;

        }

    } catch (error) {

        message.style.color = "red";
        message.textContent = "Unable to submit request. Try again.";

        console.error(error);

    } finally {

        submitButton.disabled = false;

    }

});
