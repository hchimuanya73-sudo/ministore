const profileImageInput =
    document.getElementById("profileImageInput");

const imagePreview =
    document.getElementById("imagePreview");

const imagePreviewContainer =
    document.getElementById("imagePreviewContainer");

const profileForm =
    document.getElementById("profileForm");

const updateProfileBtn =
    document.getElementById("updateProfileBtn");

const profileMessage =
    document.getElementById("profileMessage");


// Show image preview
profileImageInput.addEventListener("change", function () {

    const file = this.files[0];

    if (!file) {
        imagePreviewContainer.style.display = "none";
        return;
    }

    if (!file.type.startsWith("image/")) {
        alert("Please select an image.");
        this.value = "";
        imagePreviewContainer.style.display = "none";
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert("Image must be less than 2MB.");
        this.value = "";
        imagePreviewContainer.style.display = "none";
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        imagePreview.src = event.target.result;
        imagePreviewContainer.style.display = "block";
    };

    reader.readAsDataURL(file);
});


// AJAX profile update
profileForm.addEventListener("submit", function (event) {

    event.preventDefault();

    const file = profileImageInput.files[0];

    if (!file) {
        profileMessage.innerHTML = `
            <div class="alert alert-warning">
                Please select a profile picture.
            </div>
        `;
        return;
    }

    const formData = new FormData();
    formData.append("profile_image", file);

    updateProfileBtn.disabled = true;
    updateProfileBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Updating...
    `;

    fetch("../update_profile.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if (data.success) {

            // Update offcanvas image immediately
            let offcanvasImage =
                document.getElementById("offcanvasProfileImage");

            if (offcanvasImage.tagName !== "IMG") {

                const newImage = document.createElement("img");

                newImage.id = "offcanvasProfileImage";
                newImage.className = "rounded-circle shadow";
                newImage.style.width = "120px";
                newImage.style.height = "120px";
                newImage.style.objectFit = "cover";
                newImage.alt = "Profile";

                offcanvasImage.replaceWith(newImage);
                offcanvasImage = newImage;
            }

            offcanvasImage.src =
                data.image + "?v=" + Date.now();


            // Update navbar image immediately
            let navbarImage =
                document.getElementById("navbarProfileImage");

            if (navbarImage.tagName !== "IMG") {

                const newNavbarImage = document.createElement("img");

                newNavbarImage.id = "navbarProfileImage";
                newNavbarImage.className = "rounded-circle";
                newNavbarImage.style.width = "45px";
                newNavbarImage.style.height = "\";
                newNavbarImage.style.objectFit = "cover";
                newNavbarImage.alt = "Profile";

                navbarImage.replaceWith(newNavbarImage);
                navbarImage = newNavbarImage;
            }

            navbarImage.src =
                data.image + "?v=" + Date.now();


            profileMessage.innerHTML = `
                <div class="alert alert-success">
                    Profile picture updated successfully!
                </div>
            `;

            profileImageInput.value = "";
            imagePreviewContainer.style.display = "none";

        } else {

            profileMessage.innerHTML = `
                <div class="alert alert-danger">
                    ${data.message}
                </div>
            `;
        }
    })
    .catch(error => {

        console.error(error);

        profileMessage.innerHTML = `
            <div class="alert alert-danger">
                Something went wrong. Please try again.
            </div>
        `;
    })
    .finally(() => {

        updateProfileBtn.disabled = false;
        updateProfileBtn.innerHTML = "Update Profile";
    });
});