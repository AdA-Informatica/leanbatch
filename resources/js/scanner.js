document.addEventListener('DOMContentLoaded', () => {
    let scanner = null;
    let scannerActive = false;
    let tryingToStopScanner = false;
    let barcodeRead = false;

    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopBtn');

    // Start de camera.
    async function startScanner() {
        if (scannerActive || scanner || tryingToStopScanner) {
            return;
        }

        startBtn.disabled = true;
        barcodeRead = false;

        try {
            scanner = new Html5Qrcode('reader');

            await scanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 150 },
                    aspectRatio: 1.5
                },
                async (barcode) => {
                    if (!scannerActive || barcodeRead) {
                        return;
                    }

                    barcodeRead = true;
                    scannerActive = false;

                    console.log(barcode);

                    stopScanner();

                    try {
                        const response = await fetch('/scan/lookup', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).content
                            },
                            body: JSON.stringify({ barcode })
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(
                                data.message ||
                                'De scan kon niet worden opgeslagen.'
                            );
                        }

                        window.location.replace(
                            '/ingredients/details/' +
                            encodeURIComponent(barcode)
                        );
                    } catch (error) {
                        console.error('Scan verwerken mislukt:', error);
                        alert(
                            error.message ||
                            'De scan kon niet worden verwerkt.'
                        );
                    }
                },
                () => {
                    // Geen barcode gevonden: dit is normaal.
                }
            );

            scannerActive = true;
            startBtn.disabled = true;
            stopBtn.disabled = false;
        } catch (error) {
            console.error('Scanner starten mislukt:', error);

            if (scanner) {
                try {
                    await scanner.clear();
                } catch (clearError) {
                    console.error(
                        'Scanner opruimen mislukt:',
                        clearError
                    );
                }
            }

            scanner = null;
            scannerActive = false;
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }
    }

    // Stop de camera.
    function stopScanner() {
        if (!scanner || tryingToStopScanner) return;

        tryingToStopScanner = true;

        const actieveScanner = scanner;
        scanner = null;
        scannerActive = false;

        try {
            actieveScanner.stop();
        } catch (error) {
            console.error('Scanner stoppen mislukt:', error);
        } finally {
            try {
                actieveScanner.clear();
            } catch (error) {
                console.error('Scanner opruimen mislukt:', error);
            }

            tryingToStopScanner = false;
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }
    }

    // Koppel de knoppen.
    startBtn.addEventListener('click', startScanner);
    stopBtn.addEventListener('click', stopScanner);
});
