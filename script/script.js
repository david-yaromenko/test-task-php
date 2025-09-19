


document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("dateForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch("/api/getStatuses.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("#leadsTable tbody");
            tbody.innerHTML = "";

            if (Array.isArray(data)) {
                data.forEach(user => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
                        <td>${user.id}</td>
                        <td>${user.email}</td>
                        <td>${user.status}</td>
                        <td>${user.ftd}</td>
                    `;
                    tbody.appendChild(row);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="4">Data undefined</td></tr>';
            }
        })
        .catch(err => console.error(err));
    });
});

document.addEventListener("DOMContentLoaded", function () {

    const today = new Date().toISOString().split("T")[0];
    const weekAgo = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split("T")[0];

    fetch("/api/getStatuses.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            date_from: weekAgo,
            date_to: today
        })
    }).then(res => res.json())

        .then(leads => {

            const tbody = document.querySelector("#leadsTable tbody");

            tbody.innerHTML = "";

            leads.forEach(user => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
          <td>${user.id}</td>
          <td>${user.email}</td>
          <td>${user.status}</td>
          <td>${user.ftd}</td>
        `;
                tbody.appendChild(tr);
            });
        })
        .catch(err => {
            console.error(err);
        });
});

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("sendForm");
    const statusMessage = document.getElementById("statusMessage");

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        
        const formData = new FormData(form);

        fetch("/api/addLead.php", {
            method: "POST",
            body: formData
        })
            .then(response => response.text())
            .then(text => {
                statusMessage.innerText = "Send successful";
                form.reset();
                console.log(text)
            })
            .catch(err => {
                statusMessage.innerText = "Error send";
                console.error(err);
            });
    });
});




