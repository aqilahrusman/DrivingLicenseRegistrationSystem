function fillClassDetails() {
    const classSelection = document.getElementById('classSelection');
    const selectedOption = classSelection.options[classSelection.selectedIndex];
    document.getElementById('classPackage').value = selectedOption.getAttribute('data-package');
    document.getElementById('className').value = selectedOption.getAttribute('data-name');
    document.getElementById('classPrice').value = selectedOption.getAttribute('data-price');
}

function selectSchool(schoolId) {

    // Deselect all options
    document.querySelectorAll('.school-option').forEach(option => option.classList.remove('selected'));
    
    // Select the clicked option
    document.getElementsByClassName("sch_id")[0].value = schoolId;

    const selectedOption = document.querySelector('.school-option input[value="' + schoolId + '"]');
    if (selectedOption) {
        selectedOption.parentNode.classList.add('selected');
    }

 
}

function nextStep(step) {
    document.querySelectorAll('.step').forEach(stepElement => stepElement.classList.remove('active'));
    document.getElementById('step' + step).classList.add('active');

    if (step === 5) {
        // Update confirmation details
        document.getElementById('confirmClassName').textContent = document.getElementById('className').value;
        document.getElementById('confirmClassPrice').textContent = document.getElementById('classPrice').value;
        const selectedSchool = document.querySelector('.school-option.selected');
        if (selectedSchool) {
            document.getElementById('confirmSchoolName').textContent = selectedSchool.querySelector('label').textContent;
        }

        // Calculate total payment including tax (assuming tax is 8%)
        let classPrice = parseFloat(document.getElementById('classPrice').value);
        let tax = 0.08; // 8% tax rate
        let totalPayment = classPrice + (classPrice * tax);

        // Display total payment
        document.getElementById('confirmTotalPayment').textContent = totalPayment.toFixed(2); // Assuming 2 decimal places for currency
    }
}


function prevStep(step) {
    document.querySelectorAll('.step').forEach(stepElement => stepElement.classList.remove('active'));
    document.getElementById('step' + step).classList.add('active');
}

function validateStep(step) {
    let valid = true;
    let message = '';

    switch (step) {
        case 1:
            if (document.getElementById('classSelection').value === '') {
                valid = false;
                message = 'Please choose a class.';
            }
            break;
        case 2:
            if (!document.querySelector('.school-option.selected')) {
                valid = false;
                message = 'Please choose a school.';
            }
            break;
        case 3:
            if (document.getElementById('docPhoto').files.length === 0) {
                valid = false;
                message = 'Please upload a document photo.';
            }
            break;
        case 4:
            if (document.getElementById('cardHolderName').value === '' ||
                document.getElementById('cardNumber').value === '' ||
                document.getElementById('expiryMonth').value === '' ||
                document.getElementById('expiryYear').value === '' ||
                document.getElementById('ccvNumber').value === '') {
                valid = false;
                message = 'Please fill in all payment details.';
            }
            break;
    }

    if (valid) {
        nextStep(step + 1);
    } else {
        showPopup(message);
    }
}

function submitForm() {
    const formData = new FormData(document.getElementById('multiStepForm'));
    
    // Fetch the total payment value from confirmation section
    const totalPayment = document.getElementById('confirmTotalPayment').textContent.trim();
    
    // Append total_payment to the formData object
    formData.append('total_payment', totalPayment);

    fetch('submit_form.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showPopup(data.message);
        } else {
            showPopup(data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}




function showPopup(message) {
    document.getElementById('popupContent').textContent = message;
    document.getElementById('popupMessage').style.display = 'block';
}

function closePopup() {
    document.getElementById('popupMessage').style.display = 'none';
}




