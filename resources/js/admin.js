

document.addEventListener("DOMContentLoaded", () => {

    // ==========================
    // Sidebar
    // ==========================
    const sidebar = document.getElementById("sidebar");
    const toggle = document.getElementById("toggleSidebar");
    const main = document.getElementById("mainContent");

    if (sidebar && toggle && main) {
        toggle.addEventListener("click", () => {
            sidebar.classList.toggle("w-[280px]");
            sidebar.classList.toggle("w-20");

            main.classList.toggle("ml-[280px]");
            main.classList.toggle("ml-20");
        });
    }

    // ==========================
    // Button Animation
    // ==========================
    document.querySelectorAll("button").forEach(btn => {
        btn.addEventListener("mousedown", () => btn.classList.add("scale-95"));
        btn.addEventListener("mouseup", () => btn.classList.remove("scale-95"));
        btn.addEventListener("mouseleave", () => btn.classList.remove("scale-95"));
    });

    // ==========================
    // AJAX Search Participant
    // ==========================
    function loadParticipants(url = window.location.pathname) {

        if (!$("#table-container").length) return;

        $.ajax({
            url: url,
            type: "GET",
            data: {
                competition_id: $("#competition_id").val(),
                status: $("#status").val(),
                institution: $("#institution").val(),
                search: $("#search").val(),
            },

            success: function (response) {
                $("#table-container").html(response);
            }
        });
    }

    // Search realtime
    $("#search").on("keyup", function () {
        loadParticipants();
    });

    // Filter competition
    $("#competition_id").on("change", function () {
        loadParticipants();
    });

    // Filter status
    $("#status").on("change", function () {
        loadParticipants();
    });

    // Filter institution
    $("#institution").on("keyup", function () {
        loadParticipants();
    });

    // AJAX Pagination
    $(document).on("click", ".pagination a", function (e) {

        e.preventDefault();

        loadParticipants($(this).attr("href"));

    });

});

    // ==========================
    // Dashboard Charts
    // ==========================

    if (document.getElementById("registrationChart")) {

        const ctx = document.getElementById("registrationChart");

        new Chart(ctx, {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
                datasets: [{
                    label: "Registrasi",
                    data: [12, 20, 35, 28, 45, 60],
                    borderColor: "#2563eb",
                    backgroundColor: "rgba(37,99,235,0.15)",
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

    }


    if (document.getElementById("paymentChart")) {

        const ctx = document.getElementById("paymentChart");

        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: [
                    "Verified",
                    "Waiting",
                    "Rejected"
                ],
                datasets: [{
                    data: [70, 20, 10],
                    backgroundColor: [
                        "#22c55e",
                        "#f59e0b",
                        "#ef4444"
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

    }
