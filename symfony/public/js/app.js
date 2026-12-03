// FEATURE:LIKE_BUTTON (3/8) - sends the like in the background (no page reload) -> POST to BlogController::like (route app_article_like)
// This file is loaded on every page by base.html.twig.
const likeButton = document.querySelector("#like-button");

// #like-button only exists in blog/show.html.twig, so the code does nothing on other pages.
if (likeButton) {
    likeButton.addEventListener("click", async () => {
        // data-url and data-token are written on the button by blog/show.html.twig.
        const url = likeButton.dataset.url;
        const token = likeButton.dataset.token;

        // Send the token as the "_token" POST field, checked by isCsrfTokenValid() in the controller.
        const formData = new FormData();
        formData.append("_token", token);

        try {
            const response = await fetch(url, {
                method: "POST",
                body: formData,
                headers: {
                    // Marks the request as AJAX (Symfony's isXmlHttpRequest() returns true).
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            // FEATURE:LIKE_BUTTON (7/8) - reads the JSON {success, message, likes, alreadyLiked} and updates the page
            const data = await response.json();

            // 403 when the CSRF token is invalid: go to the catch block below.
            if (!response.ok) {
                throw new Error(data.message || "Une erreur est survenue.");
            }

            document.querySelector("#like-count").textContent = data.likes;

            const likeMessage = document.querySelector("#like-message");

            // alreadyLiked is true when this session had already liked (one like per session).
            if (data.alreadyLiked) {
                likeMessage.textContent = "Vous aimez déjà cet article.";
            } else {
                likeMessage.textContent = "Merci pour votre like !";
            }

            // Disable the button so the visitor cannot send the same like again.
            likeButton.disabled = true;
        } catch (error) {
            // Network or server error: show a message in #like-message, the page keeps working.
            document.querySelector("#like-message").textContent =
                "Impossible d’enregistrer votre like. Réessayez.";
            console.error(error);
        }
    });
}
