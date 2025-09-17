<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{asset('') }}assets/images/KSG Logo (1).png" type="image/png" />
    <!--plugins-->
    <link href="{{asset('') }}assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="{{asset('') }}assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="{{asset('') }}assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <!-- loader-->
    <link href="{{asset('') }}assets/css/pace.min.css" rel="stylesheet" />
    <script src="{{asset('') }}assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="{{asset('') }}assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{asset('') }}assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="{{asset('') }}assets/css/app.css" rel="stylesheet">
    <link href="{{asset('') }}assets/css/icons.css" rel="stylesheet">
    <title>KSG Career Portal</title>
    <style>
        /* Custom styles */
        body {
            background-color: #ffffff; /* White background */
            color: #000000; /* Black text for the entire page */
        }

        .login-container {
            background-color: #ffffff; /* White background for login container */
            border-radius: 15px; /* Soft edges */
            box-shadow: 0 8px 16px rgba(0, 100, 0, 0.3); /* Dark green shadow */
            padding: 30px;
            max-width: 500px; /* Wider container */
            margin: 0 auto;
            border: 1px solid #e0e0e0; /* Light border for subtle definition */
        }

        .login-container .btn {
            background-color: #8B4513; /* Brown color for button */
            color: #ffffff; /* White text */
            border: none;
            transition: background-color 0.3s ease;
        }

        .login-container .btn:hover {
            background-color: #ffffff; /* White background on hover */
            color: #8B4513; /* Brown text on hover */
            border: 1px solid #8B4513; /* Brown border on hover */
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: block;
        }

        .alert-success {
            background-color: yellow; /* Yellow background for success */
            color: #000000; /* Black text color */
            border: 1px solid #ccc; /* Border for the alert */
        }

        .alert-danger {
            background-color: #f8d7da; /* Light red background for errors */
            color: #000000; /* Black text color */
            border: 1px solid #f5c6cb; /* Border for the alert */
        }

        /* Ensure all text is black */
        h4, h5, label, a, .form-control, .text-danger {
            color: #000000 !important; /* Black text */
        }

        /* Wider input fields */
        .form-control {
            width: 100%; /* Full width */
            padding: 10px; /* Larger padding for better usability */
            font-size: 1rem; /* Larger font size */
        }

        /* Larger button */
        .btn {
            padding: 10px 20px; /* Larger padding */
            font-size: 1.1rem; /* Larger font size */
        }

        /* Assistant Button at Top-Right Corner */
        #assistant-button {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background-color: #39FF14; /* Neon green */
            color: #000000; /* Black text */
            font-size: 1.1rem;
            border-radius: 5px; /* Soft edges */
            box-shadow: 0 4px 8px rgba(0, 100, 0, 0.2); /* Dark green shadow */
        }

        #assistant-button:hover {
            background-color: #2ecc71; /* Slightly darker green on hover */
        }
    </style>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
            <!-- Assistant Button at Top-Right Corner -->
			<div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
				<button id="assistant-button" class="btn" style="background-color: #39FF14; color: #000000; font-size: 1.1rem;">
					<i class="fadeIn animated bx bx-accessibility"></i>
				</button>
			</div>
			
			<!-- Text-to-Speech Script -->
			<script>
				let isReading = false; // Track if the page is being read
				let speech = null; // Store the SpeechSynthesisUtterance object
			
				document.getElementById('assistant-button').addEventListener('click', function () {
					if (isReading) {
						// If already reading, stop it
						window.speechSynthesis.cancel();
						isReading = false;
						this.innerHTML = '<i class="fadeIn animated bx bx-accessibility"></i>'; // Update button text
					} else {
						// If not reading, start reading
						const content = document.body.innerText; // Get all text content from the page
						speech = new SpeechSynthesisUtterance(content);
						speech.lang = 'en-US'; // Set language
						speech.volume = 1; // Volume (0 to 1)
						speech.rate = 1; // Speed (0.1 to 10)
						speech.pitch = 1; // Pitch (0 to 2)
						window.speechSynthesis.speak(speech); // Speak the content
						isReading = true;
						this.innerHTML = '<i class="fas fa-wheelchair"></i> Stop Reading'; // Update button text
			
						// When speech ends, reset the button
						speech.onend = function () {
							isReading = false;
							document.getElementById('assistant-button').innerHTML = '<i class="fas fa-wheelchair"></i> Read Aloud';
						};
					}
				});
			</script>

            <div class="container">
                <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
                    <div class="col mx-auto">
                        <div class="login-container">
                            <div class="card-body">
                                <div class="p-4">
                                    <div class="mb-3 text-center">
                                        <img src="{{asset('') }}assets/images/KSG Logo (1).png" width="80" alt="KSG Logo" />
                                        <h4 class="mt-2">KSG Career Portal</h4>
                                    </div>
                                    <!-- Success Message -->
                                    @if (session('status'))
                                        <div class="alert alert-success" id="success-message">
                                            {{ session('status') }}
                                        </div>
                                    @endif

                                    <!-- General Error Message -->
                                    @if ($errors->any())
                                        <div class="alert alert-danger" id="error-message">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="text-center mb-4">
                                        <h4>Login with your Unified Payroll Number</h4>
                                        <h5><br>Dashboard to apply</h5>
                                    </div>
                                    <div class="form-body">
                                        <form class="row g-3" action="" method="POST">
                                            @csrf
                                            <div class="col-12">
                                                <label for="inputEmailAddress" class="form-label">UPN No:</label>
                                                <input type="text" class="form-control" name="upn_no" placeholder="123456789">
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
                                                <div class="col-md-6 text-end">
                                                    <a href="/staff/password">Forgot UPN NO</a>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn">Sign in</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </div>
    <!--end wrapper-->

    <!-- Bootstrap JS -->
    <script src="{{asset('') }}assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="{{asset('') }}assets/js/jquery.min.js"></script>
</body>

</html>