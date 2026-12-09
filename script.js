let currentStep = 0;
showStep(currentStep);

function showStep(step) {
    const steps = document.getElementsByClassName("form-step");
    const headers = document.querySelectorAll('.steps-header div');
    for (let i = 0; i < steps.length; i++) {
        steps[i].classList.remove("active");
        headers[i].classList.remove("active");
    }
    steps[step].classList.add("active");
    headers[step].classList.add("active");

    // Update button text and visibility
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    if (step === 0) {
        prevBtn.disabled = true;
        nextBtn.innerHTML = "Continue";
    } else {
        prevBtn.disabled = false;
        nextBtn.innerHTML = "Continue";
    }

    if (step === steps.length - 2) {
        nextBtn.innerHTML = "Submit";
    }

    if (step === steps.length - 1) {
        prevBtn.style.display = "none";
        nextBtn.style.display = "none";
    } else {
        prevBtn.style.display = "inline";
        nextBtn.style.display = "inline";
    }
}

function nextPrev(n) {
    const steps = document.getElementsByClassName("form-step");

    // Validation for current step
    if (n === 1 && !validateStep(currentStep)) {
        return false; // Exit function if validation fails
    }

    steps[currentStep].classList.remove("active");
    currentStep += n;

    if (currentStep >= steps.length) {
        // Handle form submission here
        // Redirect to the request page or handle the payment submission
        alert("Form submitted!");
        return false;
    }

    if (currentStep === steps.length - 1) {
        // Final step, update invoice
        updateInvoice();
    }
    
    showStep(currentStep);
}

function validateStep(step) {
    let isValid = true;
    
    switch (step) {
        case 0:
            // Step 1 validation
            const classSelect = document.getElementById('class');
            if (classSelect.value === "") {
                isValid = false;
                alert("Sorry, looks like there are some errors detected, please try again.");
            }
            break;
        case 1:
            // Step 2 validation
            const selectedSchool = document.getElementById('selected-school').value;
            if (selectedSchool === "") {
                isValid = false;
                alert("Sorry, looks like there are some errors detected, please try again.");
            }
            break;
        case 2:
            // Step 3 validation (optional: you can add specific file validation here if needed)
            const fileInput = document.getElementById('document');
            if (!fileInput.files || fileInput.files.length === 0) {
                isValid = false;
                alert("Sorry, looks like there are some errors detected, please try again.");
            }
            break;
        case 3:
            // Step 4 validation
            const cardName = document.getElementById('card-name').value.trim();
            const cardNumber = document.getElementById('card-number').value.trim();
            const expMonth = document.getElementById('exp-month').value;
            const expYear = document.getElementById('exp-year').value;
            const ccv = document.getElementById('ccv').value.trim();
            
            if (cardName === "" || cardNumber === "" || expMonth === "" || expYear === "" || ccv === "") {
                isValid = false;
                alert("Sorry, looks like there are some errors detected, please try again.");
            }
            break;
        default:
            break;
    }
    
    return isValid;
}

function updateInvoice() {
    const chosenClass = document.getElementById('class').value;
    const selectedSchool = document.getElementById('selected-school').value;

    document.getElementById('chosen-class').textContent = chosenClass;
    document.getElementById('chosen-school').textContent = selectedSchool;
}

function autoFill() {
    var selectedClass = document.getElementById("class").value;
    var parts = selectedClass.split(",");
    
    if (parts.length === 3) {
        document.getElementById("license").value = parts[0];
        document.getElementById("description").value = parts[1];
        document.getElementById("price").value = parts[2];
    } else {
        document.getElementById("license").value = '';
        document.getElementById("description").value = '';
        document.getElementById("price").value = '';
    }
}

function selectSchool(card, name, address, phone) {
    var schoolCards = document.getElementsByClassName("school-card");
    for (var i = 0; i < schoolCards.length; i++) {
        schoolCards[i].classList.remove("selected");
    }
    card.classList.add("selected");
    document.getElementById("selected-school").value = name + ", " + address + ", " + phone;
}

function previewFile() {
    const preview = document.getElementById('file-preview');
    const file = document.getElementById('document').files[0];
    const reader = new FileReader();

    reader.addEventListener("load", function () {
        if (file.type.startsWith("image/")) {
            preview.innerHTML = `<img src="${reader.result}" alt="File preview">`;
        } else {
            preview.innerHTML = `<p>Uploaded file: ${file.name}</p>`;
        }
    }, false);

    if (file) {
        reader.readAsDataURL(file);
    }
}
