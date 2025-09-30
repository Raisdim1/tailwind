<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Rijksoverheid Demo</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="font-sans bg-gray-100">

    <!-- Header -->
    <header class="bg-blue-900 text-white">
        <div class="container mx-auto flex items-center justify-between p-4">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <img src="https://www.rijksoverheid.nl/binaries/content/gallery/rijksoverheid/beeldmerk-rijksoverheid.svg" 
                     alt="Rijksoverheid Logo" class="h-12">
                <h1 class="text-2xl font-bold">Rijksoverheid</h1>
            </div>
            <!-- Zoekbalk -->
            <div>
                <input type="text" placeholder="Zoeken..." 
                       class="px-3 py-1 rounded-md text-black focus:outline-none">
            </div>
        </div>
    </header>

    <!-- Navigatie -->
    <nav class="bg-gray-200 shadow-md">
        <div class="container mx-auto flex gap-6 p-4">
            <a href="#" class="text-blue-900 font-medium hover:underline">Home</a>
            <a href="#" class="text-blue-900 font-medium hover:underline">Onderwerpen</a>
            <a href="#" class="text-blue-900 font-medium hover:underline">Actueel</a>
            <a href="#" class="text-blue-900 font-medium hover:underline">Overheid</a>
            <a href="#" class="text-blue-900 font-medium hover:underline">Contact</a>
        </div>
    </nav>

    <!-- Hero sectie -->
    <section class="bg-white shadow-md">
        <div class="container mx-auto flex flex-col md:flex-row items-center gap-6 p-8">
            <img src="/binaries/content/gallery/rijksoverheid/channel-afbeeldingen/logos/beeldmerk-rijksoverheid-desktop.svg" 
                 alt="Hero Afbeelding" class="rounded-lg shadow-lg md:w-1/2">
            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold text-blue-900 mb-4">Welkom bij de Rijksoverheid</h2>
                <p class="text-gray-700 mb-4">
                    De Rijksoverheid werkt aan een veilig, gezond en welvarend Nederland. 
                    Hier vindt u informatie over beleid, regels en actuele onderwerpen.
                </p>
                <a href="#" class="bg-blue-900 text-white px-4 py-2 rounded-md shadow hover:bg-blue-800">
                    Lees meer
                </a>
            </div>
        </div>
    </section>

    <!-- Content blokken -->
    <main class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 p-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-semibold text-blue-900 mb-3">Nieuws</h3>
            <p class="text-gray-600">Lees hier het laatste nieuws vanuit de Rijksoverheid.</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-semibold text-blue-900 mb-3">Onderwerpen</h3>
            <p class="text-gray-600">Vind informatie over belangrijke thema’s zoals gezondheid, onderwijs en economie.</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-semibold text-blue-900 mb-3">Contact</h3>
            <p class="text-gray-600">Neem contact op met de overheid voor vragen of opmerkingen.</p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-blue-900 text-white text-center p-6 mt-8">
        <p>&copy; 2025 Rijksoverheid Demo - Gemaakt met Tailwind CSS</p>
    </footer>

</body>
</html>
