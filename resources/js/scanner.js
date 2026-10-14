document.addEventListener('DOMContentLoaded', () => {
    let scanner = null;
    let scannerActief = false;
    let bezigMetStoppen = false;
    let barcodeVerwerkt = false;

    const statusElement = document.getElementById('status');
    const substatusElement = document.getElementById('substatus');
    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopBtn');
    const resultElement = document.getElementById('result');
    const messageElement = document.getElementById('productMessage');

    // Controleer of de benodigde HTML-elementen aanwezig zijn.
    if (
        !statusElement ||
        !substatusElement ||
        !startBtn ||
        !stopBtn ||
        !resultElement ||
        !messageElement
    ) {
        console.error('Scanner: benodigde HTML-elementen ontbreken.');
        return;
    }

    // Start de camera.
    async function startScanner() {
        if (scannerActief || scanner || bezigMetStoppen) return;

        if (!window.Html5Qrcode) {
            statusElement.textContent = 'Scanner niet beschikbaar';
            substatusElement.textContent =
                'De scannerbibliotheek kon niet worden geladen.';
            return;
        }

        startBtn.disabled = true;
        resultElement.classList.add('hidden');
        messageElement.textContent = '';

        // Verberg een eventueel eerder alternatief.
        document.getElementById('alternative')?.classList.add('hidden');
        document.getElementById('noAlternative')?.classList.add('hidden');

        barcodeVerwerkt = false;

        try {
            statusElement.textContent = 'Camera starten...';
            substatusElement.textContent =
                'Sta cameratoegang toe wanneer daarom wordt gevraagd.';

            scanner = new Html5Qrcode('reader');

            await scanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 150 },
                    aspectRatio: 1.5
                },
                async (barcode) => {
                    if (!scannerActief || barcodeVerwerkt) return;

                    barcodeVerwerkt = true;
                    scannerActief = false;

                    statusElement.textContent = 'Barcode gevonden!';
                    substatusElement.textContent =
                        'Productgegevens ophalen...';

                    await stopScanner();
                    await fetchProduct(barcode);
                },
                () => {
                    // Geen barcode gevonden: dit is normaal.
                }
            );

            scannerActief = true;
            startBtn.disabled = true;
            stopBtn.disabled = false;

            statusElement.textContent = 'Aan het scannen';
            substatusElement.textContent =
                'Houd de barcode duidelijk voor de camera.';
        } catch (error) {
            console.error('Scanner starten mislukt:', error);

            statusElement.textContent = 'Camera kon niet starten';
            substatusElement.textContent =
                'Controleer de cameratoestemming en gebruik localhost of HTTPS.';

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
            scannerActief = false;
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }
    }

    // Stop de camera.
    async function stopScanner() {
        if (!scanner || bezigMetStoppen) return;

        bezigMetStoppen = true;

        const actieveScanner = scanner;
        scanner = null;
        scannerActief = false;

        try {
            await actieveScanner.stop();
        } catch (error) {
            console.error('Scanner stoppen mislukt:', error);
        } finally {
            try {
                await actieveScanner.clear();
            } catch (error) {
                console.error('Scanner opruimen mislukt:', error);
            }

            bezigMetStoppen = false;
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }
    }

    // Haal productinformatie op via Laravel.
    async function fetchProduct(barcode) {
        messageElement.textContent = 'Productgegevens ophalen...';

        try {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            if (!csrfToken) {
                throw new Error(
                    'CSRF-token ontbreekt. Controleer layouts.app.'
                );
            }

            const response = await fetch('/scan/lookup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ barcode })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Product kon niet worden opgehaald.'
                );
            }

            // Toon de basisgegevens van het product.
            document.getElementById('productName').textContent =
                data.name || 'Onbekend product';

            document.getElementById('productBrand').textContent =
                data.brand || '';

            document.getElementById('productBarcode').textContent =
                'Barcode: ' + (data.barcode || barcode);

            document.getElementById('protein100g').textContent =
                data.protein_per_100g == null
                    ? 'Niet beschikbaar'
                    : `${data.protein_per_100g} g`;

            document.getElementById('proteinServing').textContent =
                data.protein_per_serving == null
                    ? 'Niet beschikbaar'
                    : `${data.protein_per_serving} g`;

            document.getElementById('servingSize').textContent =
                data.serving_size
                    ? `Portiegrootte: ${data.serving_size}`
                    : 'Portiegrootte niet bekend';

            // Toon de calorieën van het gescande product als dit veld bestaat.
            const caloriesElement =
                document.getElementById('calories100g');

            if (caloriesElement) {
                caloriesElement.textContent =
                    data.calories_per_100g == null
                        ? 'Niet beschikbaar'
                        : `${data.calories_per_100g} kcal`;
            }

            // Toon de productafbeelding.
            const image = document.getElementById('productImage');

            if (data.image) {
                image.src = data.image;
                image.classList.remove('hidden');
            } else {
                image.removeAttribute('src');
                image.classList.add('hidden');
            }

            // Verwerk het alternatief met minder calorieën.
            const alternative = data.alternative;

            const alternativeElement =
                document.getElementById('alternative');

            const noAlternativeElement =
                document.getElementById('noAlternative');

            alternativeElement?.classList.add('hidden');
            noAlternativeElement?.classList.add('hidden');

            if (alternative && alternativeElement) {
                const alternativeName =
                    document.getElementById('alternativeName');

                const alternativeBrand =
                    document.getElementById('alternativeBrand');

                const alternativeCalories =
                    document.getElementById('alternativeCalories');

                const alternativeDifference =
                    document.getElementById('alternativeDifference');

                const alternativeImage =
                    document.getElementById('alternativeImage');

                if (alternativeName) {
                    alternativeName.textContent =
                        alternative.name || 'Onbekend product';
                }

                if (alternativeBrand) {
                    alternativeBrand.textContent =
                        alternative.brand || '';
                }

                if (alternativeCalories) {
                    alternativeCalories.textContent =
                        `${alternative.calories_per_100g} kcal`;
                }

                if (alternativeDifference) {
                    alternativeDifference.textContent =
                        `${alternative.calories_saved} kcal minder per 100 g/ml`;
                }

                if (alternativeImage) {
                    if (alternative.image) {
                        alternativeImage.src = alternative.image;
                        alternativeImage.classList.remove('hidden');
                    } else {
                        alternativeImage.removeAttribute('src');
                        alternativeImage.classList.add('hidden');
                    }
                }

                alternativeElement.classList.remove('hidden');
            } else if (noAlternativeElement) {
                noAlternativeElement.classList.remove('hidden');
            }

            // Toon het resultaat.
            resultElement.classList.remove('hidden');

            statusElement.textContent = 'Product gevonden';
            substatusElement.textContent =
                'De voedingsinformatie is opgehaald.';

            messageElement.textContent =
                'Voedingsinformatie afkomstig van Open Food Facts.';
        } catch (error) {
            console.error('Product ophalen mislukt:', error);

            statusElement.textContent = 'Product niet opgehaald';
            substatusElement.textContent =
                'Controleer de verbinding en probeer het opnieuw.';
            messageElement.textContent = error.message;
        }
    }

    // Koppel de knoppen.
    startBtn.addEventListener('click', startScanner);
    stopBtn.addEventListener('click', stopScanner);
});

