//Funzione per zoomare in/out i contenuti
function toggleZoom(img) { 
    const overlay = document.getElementById('overlay');
    const body = document.body;

    if (img.classList.contains('zoomed')) { 
        img.classList.remove('zoomed');
        overlay.style.display = 'none';
        body.classList.remove('overlay-active');
    } else {
        img.classList.add('zoomed');
        overlay.style.display = 'block';
        body.classList.add('overlay-active');
    }
}

document.getElementById('overlay').addEventListener('click', () => {
    const zoomedImg = document.querySelector('img.zoomed');
    if (zoomedImg) zoomedImg.classList.remove('zoomed');
    document.getElementById('overlay').style.display = 'none';
    document.body.classList.remove('overlay-active');
});

//Funzione per l'aggiunta di un like
function addLike(idCont) {
const xhr = new XMLHttpRequest();
xhr.open("POST", "../php/aggiungiLike.php", true);
xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

xhr.onreadystatechange = function () {
if (xhr.readyState === 4 && xhr.status === 200) {
    const likeCountElement = document.getElementById(`like-count-${idCont}`);
    const likeImage = document.getElementById(`likeImage-${idCont}`);

    // Incrementiamo il conteggio dei like
    const newLikeCount = parseInt(likeCountElement.textContent) + 1;
    likeCountElement.textContent = newLikeCount;

    // Disabilitiamo l'icona del like e rimuovi l'evento 'onclick'
    likeImage.setAttribute('src', '../media/iconeSito/likeIco.png');  // Puoi usare una versione "disabilitata" dell'icona del like
    likeImage.removeAttribute('onclick');  // Rimuovi il click handler

    // Impediamo ulteriori clic sulla stessa immagine
    likeImage.style.pointerEvents = 'none';
}
};
xhr.send("id_cont=" + encodeURIComponent(idCont));
}

document.querySelectorAll('#salvaCommento-form').forEach(form => {
    form.addEventListener('submit', function (event) {
    event.preventDefault(); // Impediamo il comportamento predefinito del form

    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "../php/salvaCommento.php", true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        const idCont = form.querySelector('input[name="id_cont"]').value;
                        const commentsSection = document.querySelector(`#comments-section${idCont}`);
                        if (commentsSection) {
                            const newComment = document.createElement('div');
                            newComment.className = 'comment';
                            newComment.innerHTML = `<strong>${response.username}</strong> : ${response.commento}`;
                            const firstComment = commentsSection.querySelector('.comment');
                            if (firstComment) {
                                commentsSection.insertBefore(newComment, firstComment); // Inserisce sopra il primo commento
                            } else {
                                commentsSection.appendChild(newComment); // Se non ci sono commenti, aggiungi come primo
                            }
                        } else {
                            console.error(`Sezione commenti non trovata per id_cont: ${idCont}`);
                        }
                        form.reset();
                    } else {
                        alert("Errore: " + response.error);
                    }
                } catch (error) {
                    alert("SDevi essere autenticato per inviare un commento.");
                    window.location.href = "accesso.php";
                    //header("Location: ../html/accesso.php");
                }
            } else {
                alert("Errore nella connessione al server. Riprova.");
            }
        }
    };

    xhr.send(formData);
    }); //Chiusura submit
}); //Chiusura querySelector

//Gestione visualizzazione footer
window.addEventListener("mousemove", (event) => {
    const footer= document.querySelector("footer");
    const windowHeight = window.innerHeight; 
    const mouseY = event.clientY; 
    if (mouseY >= windowHeight - 50) { 
        footer.classList.add("visible");
    } else {
        footer.classList.remove("visible");
    }
});

//Funzione di fltraggio contenuti
function filterContent() {
    let input = document.getElementById("ricerca").value.toLowerCase();
    let tutorials = document.querySelectorAll(".tutorial");

    tutorials.forEach(tutorial => {
        let authorDiv = tutorial.querySelector(".autore"); // Seleziona il div con l'autore
        let titoloDiv = tutorial.querySelector(".titolo"); // Seleziona il div con il titolo
        let title = titoloDiv.textContent.toLowerCase().replace("titolo: ", "");
        let username = authorDiv.textContent.toLowerCase().replace("autore: ", "").trim();

        if (username.includes(input) || title.includes(input)) {
            tutorial.style.display = "block"; // Mostra se corrisponde
        } else {
            tutorial.style.display = "none";  // Nasconde se non corrisponde
        }
    });
}
document.getElementById("ricerca").addEventListener("input", filterContent);
