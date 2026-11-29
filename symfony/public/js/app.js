// Handle the like button without refreshing the article page.
const likeButton = document.querySelector("#like-button");

// The button only exists on pages where the like feature is available.
if (likeButton) {
    likeButton.addEventListener("click", async () => {
        // The URL and CSRF token are added to the button by the Twig template.
        const url = likeButton.dataset.url;
        const token = likeButton.dataset.token;

        // Send the security token with the request so Symfony can validate it.
        const formData = new FormData();
        formData.append("_token", token);

        try {
            // Send a POST request to save the like on the server.
            const response = await fetch(url, {
                method: "POST",
                body: formData,
                headers: {
                    // This header tells Symfony that the request comes from JavaScript.
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            // Read the JSON response returned by the controller.
            const data = await response.json();

            // Stop here if the server returned an error.
            if (!response.ok) {
                throw new Error(data.message || "Une erreur est survenue.");
            }

            // Update the number of likes directly in the page.
            document.querySelector("#like-count").textContent = data.likes;

            const likeMessage = document.querySelector("#like-message");

            // Show a different message if this visitor already liked the article.
            if (data.alreadyLiked) {
                likeMessage.textContent = "Vous aimez déjà cet article.";
            } else {
                likeMessage.textContent = "Merci pour votre like !";
            }

            // Prevent another click after the like has been saved.
            likeButton.disabled = true;
        } catch (error) {
            // Keep the page usable and show a message if the request failed.
            document.querySelector("#like-message").textContent =
                "Impossible d’enregistrer votre like. Réessayez.";
            console.error(error);
        }
    });
}
