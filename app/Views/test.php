<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner</title>

    <!-- Include the html5-qrcode library -->
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode/minified/html5-qrcode.min.js"></script>


    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        h1 {
            color: #333;
        }

        #qr-reader {
            width: 300px;
            margin: 20px auto;
        }

        #result {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>

    <h1>QR Code Reader</h1>
    
    <!-- Container to display the QR scanner -->
    <div id="qr-reader"></div>
    
    <!-- Placeholder to show the decoded QR code result -->
    <div id="result">Scanned QR Code: <span id="decodedText"></span></div>

    <script>
        // Function that gets called when a QR code is successfully scanned
        function onScanSuccess(decodedText, decodedResult) {
            // Show the decoded text (QR code content)
            document.getElementById("decodedText").textContent = decodedText;
            console.log(`QR Code decoded: ${decodedText}`, decodedResult);
        }

        // Function that gets called when there is an error while scanning
        function onScanError(errorMessage) {
            // Handle scan error here (optional)
            console.warn(`Scan error: ${errorMessage}`);
        }

        // Initialize the QR Code scanner after the page has loaded
        window.onload = function() {
            const html5QrCode = new Html5Qrcode("qr-reader");
            html5QrCode.start(
                { facingMode: "environment" },  // Use back camera if available
                {
                    fps: 10,                      // Scans per second
                    qrbox: { width: 250, height: 250 } // Optional: scanning box size
                },
                onScanSuccess,
                onScanError
            ).catch(err => {
                // Handle camera access error
                console.error(`Camera initialization failed: ${err}`);
            });
        };
    </script>

</body>
</html>