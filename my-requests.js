
const requestsDiv = document.getElementById("requests");

async function loadMyRequests() {

    requestsDiv.textContent = "Loading your requests...";

    try {

        const response = await fetch("php/get_my_requests.php");
        const data = await response.json();

        if (!data.success) {
            requestsDiv.textContent = data.message;
            return;
        }

        requestsDiv.innerHTML = "";

        if (data.requests.length === 0) {
            requestsDiv.textContent = "You have not submitted any blood requests yet.";
            return;
        }

        data.requests.forEach(function(request) {

            const card = document.createElement("div");
            card.className = "donor-result";

            const heading = document.createElement("h3");
            heading.textContent = "Request #" + request.request_id;

            const patient = document.createElement("p");
            patient.textContent = "Patient: " + request.patient_name;

            const blood = document.createElement("p");
            blood.textContent = "Blood Group: " + request.blood_group;

            const city = document.createElement("p");
            city.textContent = "City: " + request.city;

            const hospital = document.createElement("p");
            hospital.textContent = "Hospital: " + request.hospital_name;

            const address = document.createElement("p");
            address.textContent = "Address: " + request.hospital_address;

            const units = document.createElement("p");
            units.textContent = "Units Required: " + request.units_required;

            const urgency = document.createElement("p");
            urgency.textContent = "Urgency: " + request.urgency;

            const status = document.createElement("p");
            status.textContent = "Request Status: " + request.status;

            const accepted = document.createElement("p");
            accepted.textContent = "Donors Accepted: " + request.accepted_count;

            const declined = document.createElement("p");
            declined.textContent = "Donors Declined: " + request.declined_count;

            card.append(
                heading, patient, blood, city, hospital,
                address, units, urgency, status, accepted, declined
            );

            if (request.status !== "Completed" &&
                request.status !== "Cancelled") {

                const cancelButton = document.createElement("button");
                cancelButton.textContent = "Cancel Request";
                cancelButton.style.backgroundColor = "#b22222";

                cancelButton.addEventListener("click", function() {
                    cancelRequest(request.request_id);
                });

                card.appendChild(cancelButton);
            }

            requestsDiv.appendChild(card);

        });

    } catch (error) {

        requestsDiv.textContent = "Unable to load your requests.";

        console.error(error);
    }
}


async function cancelRequest(requestId) {

    const confirmed = confirm(
        "Are you sure you want to cancel this blood request?"
    );

    if (!confirmed) {
        return;
    }

    try {

        const response = await fetch("php/cancel_request.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                request_id: requestId
            })

        });

        const data = await response.json();

        alert(data.message);

        if (data.success) {
            loadMyRequests();
        }

    } catch (error) {

        alert("Unable to cancel the request.");

        console.error(error);
    }
}

loadMyRequests();
