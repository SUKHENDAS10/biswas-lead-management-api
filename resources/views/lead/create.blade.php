
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lead Registration Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">Lead Registration Form</h4>
                </div>

                <div class="card-body p-4">

                    <!-- Success Message -->
                    <div id="successMessage"
                         class="alert alert-success d-none"></div>

                    <!-- Error Message -->
                    <div id="errorMessage"
                         class="alert alert-danger d-none"></div>

                    <!-- Lead Form -->
                    <form id="leadForm">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter your name"
                                   maxlength="100"
                                   required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Enter your email"
                                   maxlength="150"
                                   required>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>

                            <input type="tel"
                                   name="phone"
                                   class="form-control"
                                   placeholder="01XXXXXXXXX"
                                   pattern="01[3-9][0-9]{8}"
                                   maxlength="11"
                                   required>

                            <small class="text-muted">
                                Enter 11-digit Bangladesh mobile number.
                            </small>
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label class="form-label">Message</label>

                            <textarea name="message"
                                      class="form-control"
                                      rows="4"
                                      maxlength="2000"
                                      placeholder="Write your message"
                                      required></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                id="submitButton"
                                class="btn btn-primary w-100">

                            Submit Lead

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- JavaScript -->
<script>

const leadForm = document.getElementById('leadForm');

const successMessage = document.getElementById('successMessage');

const errorMessage = document.getElementById('errorMessage');

const submitButton = document.getElementById('submitButton');


// Form Submit Event
leadForm.addEventListener('submit', async function(e) {

    e.preventDefault();

    // Hide Previous Messages
    successMessage.classList.add('d-none');
    errorMessage.classList.add('d-none');

    // Disable Button
    submitButton.disabled = true;
    submitButton.innerText = 'Submitting...';

    // Get Form Data
    const formData = new FormData(leadForm);

    const data = Object.fromEntries(formData.entries());

    try {

        // Send Data to Laravel API
        const response = await fetch('/api/leads', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },

            body: JSON.stringify(data)

        });

        const result = await response.json();

        // Handle API Errors
        if (!response.ok) {

            let errorText = result.message || 'Submission failed.';

            if (result.errors) {

                errorText += '\n' +
                    Object.values(result.errors)
                        .flat()
                        .join('\n');

            }

            throw new Error(errorText);

        }

        // Success Message
        successMessage.innerText = result.message;

        successMessage.classList.remove('d-none');

        // Reset Form
        leadForm.reset();

    }

    catch (error) {

        // Display Error
        errorMessage.innerText = error.message;

        errorMessage.classList.remove('d-none');

        console.error('Lead submission error:', error);

    }

    finally {

        // Enable Button
        submitButton.disabled = false;

        submitButton.innerText = 'Submit Lead';

    }

});

</script>

</body>
</html>
