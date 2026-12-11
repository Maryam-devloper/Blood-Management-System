const requestsTableBody = document.getElementById("requestsTableBody");

const searchInput = document.getElementById("searchInput");
const bloodGroupFilter = document.getElementById("bloodGroupFilter");
const cityFilter = document.getElementById("cityFilter");
const statusFilter = document.getElementById("statusFilter");

const message = document.getElementById("message");

const statuses = [
    "Pending",
    "Notified",
    "Accepted",
    "Completed",
    "Cancelled"
];

// Load requests from PHP
async function loadRequests() {

    requestsTableBody.innerHTML = `
        <tr>
            <td colspan="12">Loading requests...</td>
        </tr>
    `;

    const search = encodeURIComponent(searchInput.value.trim());
    const bloodGroup = encodeURIComponent(bloodGroupFilter.value);
    const city = encodeURIComponent(cityFilter.value);
    const status = encodeURIComponent(statusFilter.value);

    try {

        const response = await fetch(
            `php/admin_requests.php?search=${search}&blood_group=${bloodGroup}&city=${city}&status=${status}`
        );

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        displayRequests(data.requests);

    } catch (error) {

        requestsTableBody.innerHTML = `
            <tr>
                <td colspan="12">Unable to load requests.</td>
            </tr>
        `;

        showMessage(error.message, "error");
    }
}

// Display requests in table
function displayRequests(requests) {

    requestsTableBody.innerHTML = "";

    if (requests.length === 0) {

        requestsTableBody.innerHTML = `
            <tr>
                <td colspan="12">No blood requests found.</td>
            </tr>
        `;

        return;
    }

    requests.forEach(request => {

        const row = document.createElement("tr");

        const values = [
            request.request_id,
            request.patient_name,
            request.requester_name,
            request.blood_group,
            request.city,
            request.hospital_name,
            request.contact_number,
            request.units_required,
            request.urgency,
            request.status,
            request.created_at
        ];

        values.forEach(value => {

            const cell = document.createElement("td");

            cell.textContent = value ?? "";

            row.appendChild(cell);

        });

        // Status update cell
        const actionCell = document.createElement("td");

        const select = document.createElement("select");

        statuses.forEach(status => {

            const option = document.createElement("option");

            option.value = status;
            option.textContent = status;

            if (status === request.status) {
                option.selected = true;
            }

            select.appendChild(option);

        });

        const updateButton = document.createElement("button");

        updateButton.textContent = "Update";
        updateButton.className = "activate-btn";

        // Cancelled requests cannot be reopened here.
        if (request.status === "Cancelled") {

            select.disabled = true;
            updateButton.disabled = true;

        }

        updateButton.addEventListener("click", () => {

            updateRequestStatus(
                request.request_id,
                select.value,
                request.status
            );

        });

        actionCell.appendChild(select);
        actionCell.appendChild(updateButton);

        row.appendChild(actionCell);

        requestsTableBody.appendChild(row);

    });
}

// Update request status
async function updateRequestStatus(requestId, newStatus, oldStatus) {

    if (newStatus === oldStatus) {
        showMessage("Please select a different status.", "error");
        return;
    }

    if (newStatus === "Completed") {

        const confirmed = confirm(
            "Mark this request as Completed only if the donation has been verified. Continue?"
        );

        if (!confirmed) {
            return;
        }

    } else {

        const confirmed = confirm(
            `Are you sure you want to change the request status to ${newStatus}?`
        );

        if (!confirmed) {
            return;
        }

    }

    try {

        const response = await fetch("php/admin_requests.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                request_id: requestId,
                status: newStatus,
                csrf_token: csrfToken

            })

        });

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        showMessage(data.message, "success");

        loadRequests();

    } catch (error) {

        showMessage(error.message, "error");

    }
}

// Show success/error message
function showMessage(text, type) {

    message.textContent = text;

    message.style.color = type === "success"
        ? "green"
        : "red";

}

// Search and filters
searchInput.addEventListener("input", loadRequests);

bloodGroupFilter.addEventListener("change", loadRequests);

cityFilter.addEventListener("change", loadRequests);

statusFilter.addEventListener("change", loadRequests);

// Reset filters
document.getElementById("resetBtn").addEventListener("click", () => {

    searchInput.value = "";
    bloodGroupFilter.value = "";
    cityFilter.value = "";
    statusFilter.value = "";

    loadRequests();

});

// Load requests when page opens
loadRequests();