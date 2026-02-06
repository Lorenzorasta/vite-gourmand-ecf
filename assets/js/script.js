document.addEventListener('DOMContentLoaded', () => {
    fetchValidatedReviews();
});

async function fetchValidatedReviews() {
    try {
        // Dans le projet réel : fetch('../api/get_reviews.php?status=validated');
        const reviews = [
            { author: "Jean D.", comment: "Excellent rapport qualité/prix !", rating: 5 },
            { author: "Sophie L.", comment: "Le menu de Pâques était divin.", rating: 4 }
        ];
        renderReviews(reviews);
    } catch (error) {
        console.error("Erreur lors du chargement des avis", error);
    }
}

function renderReviews(data) {
    const container = document.getElementById('reviewsContainer');
    container.innerHTML = data.map(r => `
        <div class="review-card">
            <p class="rating">${"⭐".repeat(r.rating)}</p>
            <p>"${r.comment}"</p>
            <p class="author">- ${r.author}</p>
        </div>
    `).join('');
}