// Fonction utilitaire : affiche une alerte personnalisée
function showWelcomeMessage(message) {
alert(message);
}
function initAccueilPage() {
    console.log("Page d'accueil chargée.");

    const element = document.getElementById("lucky-number");

    if (element) {
        const number = parseInt(element.getAttribute("data-number"));

        if (number >= 50) {
            element.style.color = "purple";
            element.style.fontWeight = "bold";
        }
    }
}