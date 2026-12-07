

const pointsChart = document.getElementById("pointsChart");



new Chart(pointsChart, {
    type: "line",
    data: {
        labels: ["Wedstrijd 1", "Wedstrijd 2", "Wedstrijd 3"],
        datasets: [{
            label: "Punten",
            data: [72, 86, 76],
            borderColor: "#C11010",
            backgroundColor: "rgba(193, 16, 16, 0.2)",
            borderWidth: 3,
            fill: true,
            tension: 0.3
        }]
    }
});