const tableBody = document.getElementById("usersTableBody");
const searchInput = document.getElementById("searchInput");
const roleFilter = document.getElementById("roleFilter");
const cityFilter = document.getElementById("cityFilter");
const message = document.getElementById("message");

async function loadUsers() {

    tableBody.innerHTML = `
        <tr>
            <td colspan="8">Loading users...</td>
        </tr>
    `;

    const search = encodeURIComponent(searchInput.value.trim());
    const role = encodeURIComponent(roleFilter.value);
    const city = encodeURIComponent(cityFilter.value);

    try {

        const response = await fetch(
            `php/admin_users.php?search=${search}&role=${role}&city=${city}`
        );

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        displayUsers(data.users);

    } catch (error) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="8">Unable to load users.</td>
            </tr>
        `;

        showMessage(error.message, "error");
    }
}

function displayUsers(users) {

    tableBody.innerHTML = "";

    if (users.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="8">No users found.</td>
            </tr>
        `;

        return;
    }

    users.forEach(user => {

        const row = document.createElement("tr");

        const values = [
            user.user_id,
            user.full_name,
            user.email,
            user.phone,
            user.city,
            user.role
        ];

        values.forEach(value => {

            const cell = document.createElement("td");
            cell.textContent = value;
            row.appendChild(cell);

        });

        const isActive = Number(user.is_active) === 1;

        const statusCell = document.createElement("td");
        statusCell.textContent = isActive ? "Active" : "Deactivated";

        row.appendChild(statusCell);

        const actionCell = document.createElement("td");

        const button = document.createElement("button");

        button.textContent = isActive ? "Deactivate" : "Activate";

        button.className = isActive
            ? "deactivate-btn"
            : "activate-btn";

        button.addEventListener("click", () => {
            updateUserStatus(user.user_id, isActive ? 0 : 1);
        });

        actionCell.appendChild(button);
        row.appendChild(actionCell);

        tableBody.appendChild(row);

    });
}

async function updateUserStatus(userId, newStatus) {

    const action = newStatus === 1 ? "activate" : "deactivate";

    const confirmed = confirm(
        `Are you sure you want to ${action} this account?`
    );

    if (!confirmed) {
        return;
    }

    try {

        const response = await fetch("php/admin_users.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                user_id: userId,
                is_active: newStatus,
                csrf_token: csrfToken
            })

        });

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        showMessage(data.message, "success");

        loadUsers();

    } catch (error) {

        showMessage(error.message, "error");

    }
}

function showMessage(text, type) {

    message.textContent = text;

    message.style.color = type === "success"
        ? "green"
        : "red";

}

// Search and filters
searchInput.addEventListener("input", loadUsers);
roleFilter.addEventListener("change", loadUsers);
cityFilter.addEventListener("change", loadUsers);

// Reset filters
document.getElementById("resetBtn").addEventListener("click", () => {

    searchInput.value = "";
    roleFilter.value = "";
    cityFilter.value = "";

    loadUsers();

});

// Load users when page opens
loadUsers();