
const searchForm = document.getElementById("searchForm");
const results = document.getElementById("results");

searchForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const blood_group =
        document.getElementById("blood_group").value;

    const city =
        document.getElementById("city").value.trim();

    results.innerHTML = "<p>Searching for donors...</p>";

    try {

        const response = await fetch("php/search_donors.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                blood_group: blood_group,
                city: city
            })
        });

        const data = await response.json();

        if (!data.success) {
            results.textContent = data.message;
            return;
        }

        if (data.donors.length === 0) {
            results.textContent =
                "No available donors found for this blood group and city.";
            return;
        }

        results.innerHTML = "<h2>Available Donors</h2>";

        data.donors.forEach(function(donor) {

            const card = document.createElement("div");
            card.className = "donor-result";

            const donorName = document.createElement("h3");
            donorName.textContent = donor.full_name;

            const blood = document.createElement("p");
            blood.textContent = "Blood Group: " + donor.blood_group;

            const donorCity = document.createElement("p");
            donorCity.textContent = "City: " + donor.city;

            card.appendChild(donorName);
            card.appendChild(blood);
            card.appendChild(donorCity);

            results.appendChild(card);
        });

    } catch (error) {

        results.textContent =
            "Unable to search. Please try again.";

        console.error(error);
    }
});
