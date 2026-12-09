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
        submitForm();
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
                alert("Please select a class.");
            }
            break;
        case 1:
            // Step 2 validation
            const selectedSchool = document.getElementById('selected-school').value;
            if (selectedSchool === "") {
                isValid = false;
                alert("Please select a school.");
            }
            break;
        case 2:
            // Step 3 validation (document upload)
            const fileInput = document.getElementById('document');
            if (!fileInput.files || fileInput.files.length === 0) {
                isValid = false;
                alert("Please upload a document.");
            }
            break;
        case 3:
            // Step 4 validation (payment details)
            const cardName = document.getElementById('card-name').value.trim();
            const cardNumber = document.getElementById('card-number').value.trim();
            const expMonth = document.getElementById('exp-month').value;
            const expYear = document.getElementById('exp-year').value;
            const ccv = document.getElementById('ccv').value.trim();
            
            if (cardName === "" || cardNumber === "" || expMonth === "" || expYear === "" || ccv === "") {
                isValid = false;
                alert("Please fill in all payment details.");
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

function submitForm() {
    const form = document.getElementById('multistep-form');
    const formData = new FormData(form);

    // Simulate form submission (you may want to use fetch or AJAX here)
    fetch('regindex.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Handle response as needed (e.g., show success message)
        alert(data.message);
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function selectSchool(card, id, name, address, phone) {
    var schoolCards = document.getElementsByClassName("school-card");
    for (var i = 0; i < schoolCards.length; i++) {
        schoolCards[i].classList.remove("selected");
    }
    card.classList.add("selected");
    document.getElementById("selected-school").value = id;
}

function autoFill() {
    var selectedClass = document.getElementById("class");
    var selectedClassText = selectedClass.options[selectedClass.selectedIndex].text;

    var parts = selectedClassText.split(" : ");
    
    if (parts.length === 3) {
        document.getElementById("license").value = parts[0];
        document.getElementById("description").value = parts[1];
        document.getElementById("price").value = parts[2];
        
        var classPackage = parts[0];
        var className = parts[1];
        
        // Fetch class ID
        // fetchClassId(classPackage, className);
    } else {
        document.getElementById("license").value = '';
        document.getElementById("description").value = '';
        document.getElementById("price").value = '';
    }
}
