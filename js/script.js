function fetchData() {
    fetch('php/get_data.php')
    .then(response => response.json())
    .then(data => {
        if (data.length > 0) {
            document.getElementById('temperature').textContent = data[0].temperature;
            document.getElementById('humidity').textContent = data[0].humidity;
            document.getElementById('water_quality').textContent = data[0].water_quality;
        }
        updateChart(data);
    })
    .catch(error => console.error('Error:', error));
}

function updateChart(data) {
    const labels = data.map(row => row.recorded_at);
    const tempData = data.map(row => row.temperature);
    const humidityData = data.map(row => row.humidity);

    const ctx = document.getElementById('chart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Temperature (°C)',
                    data: tempData,
                    borderColor: 'red',
                    fill: false
                },
                {
                    label: 'Humidity (%)',
                    data: humidityData,
                    borderColor: 'blue',
                    fill: false
                }
            ]
        }
    });
}

window.onload = fetchData;
