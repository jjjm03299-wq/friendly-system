<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetch RAM API Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f9;
            color: #333;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 400px;
        }
        button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>System RAM Monitor</h2>
        <p>Current RAM: <strong id="ram-display">Loading...</strong></p>
        <button onclick="fetchRamData()">Refresh RAM</button>
    </div>

    <script>
        // Function to fetch RAM data from the API endpoint
        function fetchRamData() {
            const ramDisplay = document.getElementById('ram-display');
            ramDisplay.textContent = 'Fetching...';

            fetch('get-ram.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update the DOM with the fetched ram_mb value
                    ramDisplay.textContent = data.ram_mb + ' MB';
                })
                .catch(error => {
                    console.error('Error fetching RAM data:', error);
                    ramDisplay.textContent = 'Failed to load';
                });
        }

        // Automatically fetch data when the page loads
        window.onload = fetchRamData;
    </script>

</body>
</html>
