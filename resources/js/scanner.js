const barcodeFormats = [
    'ean_13',
    'ean_8',
    'upc_a',
    'upc_e',
    'code_128',
    'code_39',
    'itf',
    'qr_code',
];

document.addEventListener('DOMContentLoaded', () => {
    let scanner = null;
    let scannerActive = false;
    let isStopping = false;
    let barcodeRead = false;
    let detectionTimer = null;

    const reader = document.getElementById('reader');
    const videoMount = document.getElementById('videoMount');
    const scanOverlay = document.getElementById('scanOverlay');
    const detectionBox = document.getElementById('detectionBox');
    const detectionSpinner = document.getElementById('detectionSpinner');
    const emptyState = document.getElementById('emptyState');

    if (
        !reader ||
        !videoMount ||
        !scanOverlay ||
        !detectionBox ||
        !detectionSpinner ||
        !emptyState
    ) {
        return;
    }

    function showScanGuide() {
        detectionBox.style.left = '50%';
        detectionBox.style.top = '50%';
        detectionBox.style.width = '72%';
        detectionBox.style.height = '32%';
        detectionBox.style.transform = 'translate(-50%, -50%)';
        detectionBox.classList.add('flex');
        detectionBox.classList.remove('hidden');
        detectionSpinner.classList.add('hidden');
    }

    function showDetectionBox(barcode) {
        const { boundingBox, cornerPoints = [] } = barcode;
        const video = scanner.video;
        const videoRect = video.getBoundingClientRect();
        const readerRect = reader.getBoundingClientRect();
        const scale = Math.max(
            videoRect.width / video.videoWidth,
            videoRect.height / video.videoHeight
        );
        const renderedWidth = video.videoWidth * scale;
        const renderedHeight = video.videoHeight * scale;
        const offsetX =
            videoRect.left -
            readerRect.left +
            (videoRect.width - renderedWidth) / 2;
        const offsetY =
            videoRect.top -
            readerRect.top +
            (videoRect.height - renderedHeight) / 2;
        const left = offsetX + boundingBox.x * scale;
        const top = offsetY + boundingBox.y * scale;
        const width = boundingBox.width * scale;
        const height = boundingBox.height * scale;
        const firstPoint = cornerPoints[0];
        const secondPoint = cornerPoints[1];
        const angle =
            firstPoint && secondPoint
                ? (Math.atan2(
                      (secondPoint.y - firstPoint.y) * scale,
                      (secondPoint.x - firstPoint.x) * scale
                  ) *
                      180) /
                  Math.PI
                : 0;

        detectionBox.style.left = `${left}px`;
        detectionBox.style.top = `${top}px`;
        detectionBox.style.width = `${width}px`;
        detectionBox.style.height = `${height}px`;
        detectionBox.style.transform = `rotate(${angle}deg)`;
        detectionBox.classList.add('flex');
        detectionBox.classList.remove('hidden');
        detectionBox.classList.add('items-center', 'justify-center');
        detectionSpinner.classList.remove('hidden');
    }

    async function createDetector() {
        if ('BarcodeDetector' in window) {
            try {
                return {
                    detector: new window.BarcodeDetector(),
                    source: 'native',
                };
            } catch (error) {
                console.warn('Native BarcodeDetector is unavailable:', error);
            }
        }

        const { BarcodeDetectorPolyfill } = await import(
            '@undecaf/barcode-detector-polyfill'
        );

        return {
            detector: new BarcodeDetectorPolyfill({ formats: barcodeFormats }),
            source: 'wasm',
        };
    }

    async function detectFrame() {
        if (!scannerActive || !scanner || barcodeRead) {
            return;
        }

        try {
            const barcodes = await scanner.detector.detect(scanner.video);
            const detectedBarcode = barcodes[0];
            const barcode = detectedBarcode?.rawValue;

            if (barcode) {
                barcodeRead = true;
                showDetectionBox(detectedBarcode);
                scanner.video.pause();
                await new Promise((resolve) => window.setTimeout(resolve, 2500));
                await stopScanner();

                window.location.replace(
                    '/ingredients/details/' +
                        encodeURIComponent(barcode) +
                        '?scan=1'
                );
                return;
            }
        } catch (error) {
            if (scannerActive) {
                console.error('Failed to scan camera frame:', error);
            }
        }

        if (scannerActive) {
            detectionTimer = window.setTimeout(detectFrame, 250);
        }
    }

    async function startScanner() {
        if (scannerActive || scanner || isStopping) {
            return;
        }

        barcodeRead = false;

        try {
            const { detector, source } = await createDetector();
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false,
            });
            const video = document.createElement('video');

            video.className = 'h-full w-full object-cover';
            video.autoplay = true;
            video.muted = true;
            video.playsInline = true;
            video.srcObject = stream;
            videoMount.replaceChildren(video);
            scanOverlay.classList.remove('hidden');
            scanOverlay.classList.add('flex');
            emptyState.classList.add('hidden');
            showScanGuide();

            scanner = { detector, source, stream, video };
            await video.play();

            scannerActive = true;
            detectFrame();
        } catch (error) {
            console.error('Failed to start scanner:', error);
            await stopScanner();
        }
    }

    async function stopScanner() {
        if (!scanner || isStopping) {
            return;
        }

        isStopping = true;
        scannerActive = false;
        window.clearTimeout(detectionTimer);
        detectionTimer = null;

        const activeScanner = scanner;
        scanner = null;
        activeScanner.video.pause();
        activeScanner.video.srcObject = null;
        activeScanner.stream.getTracks().forEach((track) => track.stop());
        videoMount.replaceChildren();
        scanOverlay.classList.add('hidden');
        scanOverlay.classList.remove('flex');
        emptyState.classList.remove('hidden');

        isStopping = false;
    }

    startScanner();
});
