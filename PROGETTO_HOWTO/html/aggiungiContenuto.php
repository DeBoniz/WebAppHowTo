<!DOCTYPE html>
<html>
<head>
    <!-- Favicon e fogli di stile -->
    <link rel="icon" type="image/x-icon" href="../media/favicon.ico"> <!-- Icona della pagina -->
    <link rel="stylesheet" href="../css/aggiungiContenuto.css"> <!-- Stile personalizzato -->
    <meta charset="UTF-8"> <!-- Codifica del carattere -->
    <link rel="stylesheet" href="../css/autentificazione.css"> <!-- Stile aggiuntivo -->
    <title>Caricamento</title> <!-- Titolo della pagina -->
</head>
<body>
    <div class="container">
        <!-- Form per aggiungere contenuto -->
        <form id="inserisciContenuto-form" action="../php/inserisciContenuto.php" method="POST" enctype="multipart/form-data">
            <!-- Campo per inserire il titolo -->
            <input type="text" id="inputext" name="titolo" placeholder="Titolo" required spellcheck="true">

            <!-- Dropdown per selezionare una categoria -->
            <label for="categoria">Scegli la categoria:</label>
            <select id="categoria" name="categoria" required>
                <option value="">Seleziona una categoria</option>
                <!-- Elenco delle opzioni -->
                <option value="bricolage">Bricolage</option>
                <option value="studio">Studio</option>
                <option value="giardino">Giardino</option>
                <option value="cucina">Cucina</option>
                <option value="sport">Sport</option>
                <option value="viaggi">Viaggi</option>
                <option value="informatica">Informatica</option>
                <option value="media">Media</option>
                <option value="giochi">Giochi</option>
                <option value="animali">Animali</option>
            </select>

            <!-- Textarea per la descrizione del contenuto -->
            <textarea name="descrizione" id="descrizione" placeholder="Scrivi qui..." required spellcheck="true"></textarea>

            <!-- Linea di separazione -->
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #ccc;">
            
            <!-- Sezione per il caricamento di file -->
            <h1>Carica un'immagine o un video</h1>
            <div id="drop-area">
                <!-- Input nascosto per il file -->
                <input type="file" id="fileElem" name="fileElem" accept="image/*,video/*" style="display:none">
                <!-- Label per interagire con l'input -->
                <label for="fileElem" style="cursor: pointer; color: #00b4d8;">Trascina qui un file o clicca per selezionarlo</label>
            </div>
            <!-- Contenitore per l'anteprima del file -->
            <div id="preview-container"></div>
            <!-- Pulsante per inviare il form -->
            <button type="submit">Aggiungi</button>
        </form>

        <!-- Script per la gestione del caricamento -->
        <script>
            // Selezione degli elementi HTML
            const dropArea = document.getElementById('drop-area');
            const fileInput = document.getElementById('fileElem');
            const previewContainer = document.getElementById('preview-container');

            // Event listener per il dragover (quando il file è trascinato sopra)
            dropArea.addEventListener('dragover', (e) => {
                e.preventDefault(); // Impedisce il comportamento predefinito del browser
                dropArea.style.backgroundColor = '#e9e9e9'; // Cambia colore per dare feedback visivo
            }, false);

            // Event listener per il dragleave (quando il file lascia l'area)
            dropArea.addEventListener('dragleave', () => {
                dropArea.style.backgroundColor = '#f9f9f9'; // Ripristina il colore originale
            }, false);

            // Event listener per il drop (quando il file viene rilasciato nell'area)
            dropArea.addEventListener('drop', (e) => {
                e.preventDefault(); // Impedisce il comportamento predefinito
                dropArea.style.backgroundColor = '#f9f9f9'; // Ripristina il colore originale

                const files = e.dataTransfer.files[0]; // Ottiene il file trascinato
                fileInput.files = e.dataTransfer.files; // Aggiorna l'input nascosto con il file
                handleFile(files); // Gestisce il file selezionato
            }, false);

            // Event listener per il cambio dell'input file
            fileInput.addEventListener('change', () => {
                handleFile(fileInput.files[0]); // Gestisce il file selezionato dall'input
            }, false);

            // Funzione per gestire il file selezionato
            function handleFile(file) {
                if (!file) return; // Se nessun file è selezionato, interrompi
                previewContainer.innerHTML = ''; // Resetta il contenuto del contenitore di anteprima

                const fileType = file.type; // Ottiene il tipo del file
                if (fileType.startsWith('image/')) { // Se è un'immagine
                    const img = document.createElement('img'); // Crea un elemento immagine
                    img.src = URL.createObjectURL(file); // Genera un URL temporaneo per il file
                    img.alt = "Anteprima immagine";
                    previewContainer.appendChild(img); // Aggiunge l'immagine al contenitore
                } else if (fileType.startsWith('video/')) { // Se è un video
                    const video = document.createElement('video'); // Crea un elemento video
                    video.src = URL.createObjectURL(file); // Genera un URL temporaneo per il file
                    video.controls = true; // Aggiunge i controlli al video
                    previewContainer.appendChild(video); // Aggiunge il video al contenitore
                } else {
                    alert('Seleziona solo un file immagine o video.'); // Avvisa se il file non è supportato
                }
            }
        </script>
    </div>
</body>
</html>