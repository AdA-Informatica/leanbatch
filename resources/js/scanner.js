import { Html5Qrcode } from 'html5-qrcode';

document.addEventListener('DOMContentLoaded', () => {
    let scanner = null;
    let scannerActive = false;
    let isStopping = false;
    let barcodeRead = false;

    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopBtn');

    if (!startBtn || !stopBtn) {
        return;
    }

    async function startScanner() {
        if (scannerActive || scanner || isStopping) {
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
                    aspectRatio: 1.5,
                },
                async (barcode) => {
                    if (!scannerActive || barcodeRead) {
                        return;
                    }

                    barcodeRead = true;
                    await stopScanner();

                    window.location.replace(
                        '/ingredients/details/' +
                            encodeURIComponent(barcode) +
                            '?scan=1'
                    );
                },
                () => {}
            );

            scannerActive = true;
            startBtn.disabled = true;
            stopBtn.disabled = false;
        } catch (error) {
            console.error('Failed to start scanner:', error);

            if (scanner) {
                try {
                    await scanner.clear();
                } catch (clearError) {
                    console.error('Failed to clear scanner:', clearError);
                }
            }

            scanner = null;
            scannerActive = false;
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }
    }

    async function stopScanner() {
        if (!scanner || isStopping) {
            return;
        }

        isStopping = true;
        const activeScanner = scanner;
        scanner = null;
        scannerActive = false;

        try {
            await activeScanner.stop();
        } catch (error) {
            console.error('Failed to stop scanner:', error);
        } finally {
            try {
                await activeScanner.clear();
            } catch (error) {
                console.error('Failed to clear scanner:', error);
            }

            isStopping = false;
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }
    }

    startBtn.addEventListener('click', startScanner);
    stopBtn.addEventListener('click', stopScanner);
});
