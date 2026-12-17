let registerForm = document.getElementById("registerForm"); 

if (registerForm) {
    registerForm.addEventListener("submit", function(event) { 

        let password = document.getElementById("password").value;
        let confirmPassword = document.getElementById("confirm_password").value;
        let message = document.getElementById("registerMessage"); 

        if (password.length < 6) {
            event.preventDefault();
            message.innerHTML = "Password must contain at least 6 characters.";
            message.style.color = "red";
        }
        else if (password !== confirmPassword) {
            event.preventDefault();
            message.innerHTML = "Passwords do not match.";
            message.style.color = "red";
        }
    });
} 

let uploadForm = document.getElementById("uploadForm"); 

if (uploadForm) {
    uploadForm.addEventListener("submit", function(event) { 

        let image = document.getElementById("meme_image").files[0];
        let message = document.getElementById("uploadMessage"); 

        if (!image) {
            event.preventDefault();
            message.innerHTML = "Please select a meme image.";
            message.style.color = "red";
        }
        else if (!image.type.startsWith("image/")) {
            event.preventDefault();
            message.innerHTML = "Please select a valid image.";
            message.style.color = "red";
        }
    });
} 

let imageInput = document.getElementById("meme_image"); 

if (imageInput) {
    imageInput.addEventListener("change", function() { 

        let image = this.files[0]; 

        if (image && image.type.startsWith("image/")) { 

            let preview = document.getElementById("imagePreview"); 

            if (!preview) {
                preview = document.createElement("img");
                preview.id = "imagePreview";
                preview.style.width = "200px";
                preview.style.display = "block";
                this.parentNode.appendChild(preview);
            } 

            preview.src = URL.createObjectURL(image);
        }
    });
}