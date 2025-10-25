document.addEventListener("DOMContentLoaded", function () {
  fetch("/ci4/public/air/data", {
    headers: { Accept: "application/json" },
  })
    .then((response) => response.json())
    .then((data) => {
      let labels = data.map((d) => d.created_at);
      let values = data.map((d) => d.persentase);

      let ctx = document.getElementById("chartAir").getContext("2d");
      new Chart(ctx, {
        type: "line",
        data: {
          labels: labels,
          datasets: [
            {
              label: "Ketinggian Air (%)",
              data: values,
              borderColor: "blue",
              backgroundColor: "rgba(0, 0, 255, 0.2)",
              fill: true,
              tension: 0.3,
            },
          ],
        },
        options: {
          responsive: true,
          scales: {
            y: { beginAtZero: true },
          },
        },
      });

      // Tambahkan data ke tabel
      let tableBody = document.getElementById("airTableBody");
      data.forEach((d) => {
        let row = `<tr>
                <td>${d.created_at}</td>
                <td>${d.ketinggian}</td>
                <td>${d.persentase}%</td>
            </tr>`;
        tableBody.innerHTML += row;
      });
    })
    .catch((error) => console.error("Error:", error));
});
