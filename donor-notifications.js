
const notificationsDiv = document.getElementById("notifications");

async function loadNotifications() {

    notificationsDiv.textContent = "Loading notifications...";

    try {

        const response = await fetch("php/get_donor_notifications.php");

        const data = await response.json();

        if (!data.success) {
            notificationsDiv.textContent = data.message;
            return;
        }

        notificationsDiv.innerHTML = "";

        if (data.notifications.length === 0) {

            notificationsDiv.textContent =
                "You have no blood request notifications.";

            return;
        }

        data.notifications.forEach(function(item) {

            const card = document.createElement("div");
            card.className = "donor-result";

            const heading = document.createElement("h3");
            heading.textContent =
                "Blood Request #" + item.request_id;

            const group = document.createElement("p");
            group.textContent =
                "Blood Group: " + item.blood_group;

            const city = document.createElement("p");
            city.textContent = "City: " + item.city;

            const patient = document.createElement("p");
            patient.textContent =
                "Patient: " + item.patient_name;

            const hospital = document.createElement("p");
            hospital.textContent =
                "Hospital: " + item.hospital_name;

            const address = document.createElement("p");
            address.textContent =
                "Address: " + item.hospital_address;

            const units = document.createElement("p");
            units.textContent =
                "Units Required: " + item.units_required;

            const urgency = document.createElement("p");
            urgency.textContent =
                "Urgency: " + item.urgency;

            const status = document.createElement("p");
            status.textContent =
                "Your Response: " + (item.response_status || "Not Responded");

            card.append(
                heading, group, city, patient,
                hospital, address, units, urgency, status
            );

            if (!item.response_status) {

                const acceptButton = document.createElement("button");
                acceptButton.textContent = "Accept";
                acceptButton.addEventListener("click", function() {
                    respondToRequest(item.request_id, "Accepted");
                });

                const declineButton = document.createElement("button");
                declineButton.textContent = "Decline";
                declineButton.style.marginLeft = "10px";

                declineButton.addEventListener("click", function() {
                    respondToRequest(item.request_id, "Declined");
                });

                card.append(acceptButton, declineButton);
            }

            notificationsDiv.appendChild(card);
        });

    } catch (error) {

        notificationsDiv.textContent =
            "Unable to load notifications. Please try again.";

        console.error(error);
    }
}


// Send donor response to PHP.
async function respondToRequest(requestId, responseStatus) {

    const confirmed = confirm(
        "Are you sure you want to " + responseStatus + " this request?"
    );

    if (!confirmed) {
        return;
    }

    try {

        const response = await fetch("php/respond_request.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                request_id: requestId,
                response_status: responseStatus
            })
        });

        const data = await response.json();

        alert(data.message);

        if (data.success) {
            loadNotifications();
        }

    } catch (error) {

        alert("Unable to submit your response.");

        console.error(error);
    }
}

loadNotifications();
