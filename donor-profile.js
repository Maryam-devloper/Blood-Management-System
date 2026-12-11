
const profileForm = document.getElementById("profileForm");

const profileMessage =
    document.getElementById("profileMessage");


// Load donor profile when page opens.
async function loadProfile() {

    try {

        const response = await fetch("php/get_donor_profile.php");

        const data = await response.json();

        if (!data.success) {
            profileMessage.textContent = data.message;
            return;
        }

        const profile = data.profile;

        document.getElementById("full_name").value =
            profile.full_name;

        document.getElementById("email").value =
            profile.email;

        document.getElementById("phone").value =
            profile.phone;

        document.getElementById("city").value =
            profile.city;

        document.getElementById("blood_group").value =
            profile.blood_group;

        document.getElementById("availability").value =
            profile.availability;

        document.getElementById("last_donation_date").value =
            profile.last_donation_date || "";

    } catch (error) {

        profileMessage.textContent =
            "Unable to load your profile.";

        console.error(error);
    }
}


// Update donor profile.
profileForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const saveButton = document.getElementById("saveButton");

    const profileData = {

        full_name:
            document.getElementById("full_name").value.trim(),

        phone:
            document.getElementById("phone").value.trim(),

        city:
            document.getElementById("city").value,

        availability:
            document.getElementById("availability").value,

        last_donation_date:
            document.getElementById("last_donation_date").value

    };

    profileMessage.textContent = "Updating profile...";
    profileMessage.style.color = "black";

    saveButton.disabled = true;

    try {

        const response = await fetch("php/update_donor_profile.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(profileData)

        });

        const data = await response.json();

        profileMessage.textContent = data.message;

        profileMessage.style.color =
            data.success ? "green" : "red";

        if (data.success) {
            loadProfile();
        }

    } catch (error) {

        profileMessage.textContent =
            "Unable to update profile.";

        profileMessage.style.color = "red";

        console.error(error);

    } finally {

        saveButton.disabled = false;

    }

});

loadProfile();
