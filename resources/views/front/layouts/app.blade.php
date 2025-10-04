<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Title -->
    <title>KFI Inovasi Sdn Bhd | Malaysia Foreign Worker Agency | Manpower Outsourcing Malaysia</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{asset('front-assets/img/logo.png')}}">
    <link rel="apple-touch-icon" href="{{asset('front-assets/img/logo.png')}}">

    <!-- Basic SEO -->
    <meta name="description"
        content="KFI Inovasi Sdn Bhd provides trusted manpower solutions, recruitment, and compliance services across Asia.">
    <meta name="keywords" content="KFI Inovasi, manpower solutions, recruitment, compliance, Malaysia, foreign workers">
    <meta name="author" content="KFI Inovasi Sdn Bhd">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="KFI Inovasi Sdn Bhd - Manpower Solutions & Recruitment">
    <meta property="og:description" content="Trusted manpower recruitment and compliance solutions across Asia.">
    <meta property="og:image" content="https://demo.kfi.agency/img/logo.png">
    <meta property="og:url" content="https://demo.kfi.agency/">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="KFI Inovasi Sdn Bhd - Manpower Solutions">
    <meta name="twitter:description" content="Trusted manpower recruitment and compliance solutions across Asia.">
    <meta name="twitter:image" content="https://demo.kfi.agency/img/logo.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icons/6.6.6/css/flag-icons.min.css" />

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libertinus+Serif+Display&family=Lobster&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('front-assets/css/custom.css') }}">

</head>

<body>

    <!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.html">
      <img src="{{asset('front-assets/img/logo.png')}}" class="bsb-tpl-logo" alt="Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#highlight">Highlights</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#core-value">Core Values</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#manpower">Manpower</a></li>
        <li class="nav-item"><a class="nav-link" href="#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="#network">Network</a></li>
         <li class="nav-item"><a class="nav-link" href="#team">Team</a></li>
         <li class="nav-item"><a class="nav-link" href="#fqa">FQA</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Mobile Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNav">
  <div class="offcanvas-header" style="background-color:#0c7f7c;">
    <h5 class="offcanvas-title text-white">KFI AGENCY</h5>
    <button type="button" class="btn-close bg-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">

      <li class="nav-item"><a class="nav-link drawer-link" href="#home">Home</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#highlight">Highlights</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#about">About</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#core-value">Core Values</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#services">Services</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#manpower">Manpower</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#process">Process</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#network">Network</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#team">Team</a></li>
      <li class="nav-item"><a class="nav-link" href="#fqa">FQA</a></li>
      <li class="nav-item"><a class="nav-link drawer-link" href="#contact">Contact</a></li>
    </ul>
  </div>
</div>

@yield("content")

<section id="contact" style="background:#2381a1;">
  <div class="container" style="padding-top:100px;">

    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2 text-white">Contact Us</h2>
      <p class="text-white">We’d love to hear from you. Reach out today to discuss your manpower needs.</p>
    </div>
    <div class="row align-items-start g-5">

      <!-- Contact Info -->
      <div class="col-lg-5">
        <ul class="list-unstyled">
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-telephone-fill text-white text-icon fs-4 me-3"></i>
            <span class="text-white"><strong>Phone:</strong> <a href="tel:+60167023664" class="text-white text-decoration-none">+60 16-702 3664 (Farina)</a></span>
          </li>
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-telephone-fill text-white text-icon fs-4 me-3"></i>
            <span class="text-white"><strong>Phone:</strong> <a href="tel:+60126957458" class="text-white text-decoration-none">+60 12 695 7458 (Khusairi)</a></span>
          </li>
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-envelope-fill text-white text-icon fs-4 me-3"></i>
            <span class="text-white"><strong>Email:</strong> info@kfi.agency</span>
          </li>
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-whatsapp text-icon text-white fs-4 me-3"></i>
            <span class="text-white"><strong>WhatsApp:</strong> <a href="https://wa.me/60167023664" target="_blank" class="text-white"> Chat with us (Farina)</a></span>
          </li>
          <li class="mb-3 d-flex align-items-center">
            <i class="bi bi-geo-alt-fill text-white text-icon fs-4 me-3"></i>
             <span class="text-white"><strong>Address:</strong> Suite A, 30-1, Jalan Opera G U2/G, Taman TTDI Jaya, 40150 Shah Alam, Selangor</span>
          </li>
        </ul>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-7">
            <h4 class="mb-4 text-white">Send Us a Message</h4>
            <!-- ✅ Success Alert -->
            <div id="ContactSuccessAlert" class="alert alert-success bg-white text-danger d-none">
                <span id="ContactSuccessMessage"></span>
                <button type="button" class="btn-close float-end" aria-label="Close"
                    onclick="this.parentElement.classList.add('d-none')"></button>
            </div>

            <!-- ✅ Contact Form -->
            <form id="contactForm" action="{{ route('send.email') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label text-light">Name *</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Enter your full name">
                            @error('name')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label text-light">Email *</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="you@example.com">
                            @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label text-light">Phone *</label>
                            <input type="text" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}" placeholder="+60XXXXXXXXX">
                            @error('phone')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="subject" class="form-label text-light">Subject *</label>
                            <input type="text" name="subject" id="subject"
                                class="form-control @error('subject') is-invalid @enderror"
                                value="{{ old('subject') }}" placeholder="Enter Subject">
                            @error('subject')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label for="description" class="form-label text-light">Message *</label>
                            <textarea name="description" id="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="10" placeholder="Describe Here">{{ old('description') }}</textarea>
                            @error('description')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-custom  rounded-3">Send Message</button>
                    </div>
                </div>
            </form>

     <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let form = this;
            let formData = new FormData(form);

            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value,
                    "Accept": "application/json"
                }
            })
            .then(async res => {
                let data = await res.json();

                if (res.ok && data.success) {

                    let alertBox = document.getElementById('ContactSuccessAlert');
                    let messageSpan = document.getElementById('ContactSuccessMessage');
                    messageSpan.textContent = data.message;
                    alertBox.classList.remove('d-none');

                    form.reset();
                } else if (res.status === 422) {

                    let errors = data.errors;
                    Object.keys(errors).forEach(key => {
                        let input = form.querySelector(`[name="${key}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            let feedback = document.createElement('div');
                            feedback.classList.add('invalid-feedback');
                            feedback.textContent = errors[key][0];

                            if (input.nextSibling) {
                                input.parentNode.insertBefore(feedback, input.nextSibling);
                            } else {
                                input.parentNode.appendChild(feedback);
                            }
                        }
                    });
                }
            })
            .catch(err => console.error(err));
        });
        </script>


      </div>

    </div>
  </div>
  <hr class="text-white">
   <footer class="py-3  text-white text-center">
        <p class="mb-0">&copy; 2025 KFI Inovasi Sdn Bhd. All Rights Reserved. <a href="" class="text-white"  data-bs-toggle="modal" data-bs-target="#myModal"> Terms of Service </a> & <a href="" class="text-white"  data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a></p>
       <div class="modal" id="myModal">
       <div class="modal-dialog modal-xl">
         <div class="modal-content">

             <!-- Modal Header -->
             <div class="modal-header" style="background-color: #2381a1;">
                 <h4 class="modal-title text-white text-center w-100">Terms of Service (TOS)</h4>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>

             <!-- Modal Body -->
             <div class="modal-body text-start">
                 <div class="card shadow-sm border-0">
                     <div class="card-body p-4 text-start">

                         <!-- Introduction -->
                         <div class="mb-4">
                             <h5 class="fw-bold">1. Introduction</h5>
                             <p>
                                 Welcome to <strong>KF Inovasi Sdn Bhd</strong> (“we”, “our”, “us”). By accessing or
                                 using our website
                                 <a href="https://www.kfi.agency" target="_blank">www.kfi.agency</a>
                                 and our manpower services, you agree to comply with and be bound by these Terms of
                                 Service.
                             </p>
                         </div>

                         <!-- Scope of Services -->
                         <div class="mb-4">
                             <h5 class="fw-bold">2. Scope of Services</h5>
                             <p>
                                 We provide manpower recruitment, placement, and related services in compliance with
                                 Malaysian laws, including the Private Employment Agencies Act 1981 and Employment Act
                                 1955.
                             </p>
                         </div>

                         <!-- Legal Compliance -->
                         <div class="mb-4">
                             <h5 class="fw-bold">3. Legal Compliance</h5>
                             <p>
                                 We are licensed as a Private Employment Agency via our affiliate issued by the
                                 Department
                                 of Labour (JTK) and approved by the Ministry of Home Affairs (MOHA) and Ministry of
                                 Human
                                 Resources (MOHR).
                             </p>
                         </div>

                         <!-- Client Obligations -->
                         <div class="mb-4">
                             <h5 class="fw-bold">4. Client Obligations</h5>
                             <ul class="list-unstyled ms-3">
                                 <li>• Clients must provide accurate job descriptions, salary offers, and working
                                     conditions.</li>
                                 <li>• Clients must comply with Malaysian labour laws and ensure fair treatment of
                                     workers.</li>
                                 <li>• All payments and service fees must be made according to the agreed quotation and
                                     contract.</li>
                             </ul>
                         </div>

                         <!-- Worker Protection -->
                         <div class="mb-4">
                             <h5 class="fw-bold">5. Worker Protection</h5>
                             <ul class="list-unstyled ms-3">
                                 <li>• Workers’ rights are protected under Malaysian labour law.</li>
                                 <li>• Grievance channels are available to address complaints.</li>
                             </ul>
                         </div>

                         <!-- Limitation of Liability -->
                         <div class="mb-4">
                             <h5 class="fw-bold">6. Limitation of Liability</h5>
                             <p>We make reasonable efforts to ensure quality recruitment. However, we are not liable for
                                 losses or damages resulting from:</p>
                             <ul class="list-unstyled ms-3">
                                 <li>• Misrepresentation by clients or workers</li>
                                 <li>• Acts beyond our reasonable control (e.g., government delays, force majeure)</li>
                             </ul>
                         </div>

                         <!-- Intellectual Property -->
                         <div class="mb-4">
                             <h5 class="fw-bold">7. Intellectual Property</h5>
                             <p>
                                 All website content (text, images, logos) is owned by KF Inovasi Sdn Bhd and may not be
                                 reproduced without permission.
                             </p>
                         </div>

                         <!-- Amendments -->
                         <div class="mb-4">
                             <h5 class="fw-bold">8. Amendments</h5>
                             <p>
                                 We may update these Terms of Service from time to time. Updates will be published on
                                 this
                                 website with a revised effective date.
                             </p>
                         </div>

                     </div>
                 </div>
             </div>

             <!-- Modal Footer -->
             <div class="modal-footer" style="background-color: #2381a1;">
                 <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
             </div>

         </div>
     </div>
       </div>

 <div class="modal" id="privacyModal">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header" style="background-color: #2381a1;">
        <h4 class="modal-title text-white w-100 text-center">
          Privacy Policy (PDPA 2010 Compliant)
        </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body text-start">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4 text-start">

            <!-- Collection of Personal Data -->
            <div class="mb-4">
              <h5 class="fw-bold">1. Collection of Personal Data</h5>
              <p>We collect personal data from clients, candidates, and website users, including:</p>
              <ul class="list-unstyled ms-3">
                <li>• Name, contact details, NRIC/passport number</li>
                <li>• Employment history, qualifications</li>
                <li>• Company name and job requirements</li>
              </ul>
            </div>

            <!-- Purpose of Data Collection -->
            <div class="mb-4">
              <h5 class="fw-bold">2. Purpose of Data Collection</h5>
              <p>Your data is collected for:</p>
              <ul class="list-unstyled ms-3">
                <li>• Recruitment and placement services</li>
                <li>• Quota application and work permit processing</li>
                <li>• Communication and customer service</li>
                <li>• Legal and regulatory compliance</li>
              </ul>
            </div>

            <!-- Data Disclosure -->
            <div class="mb-4">
              <h5 class="fw-bold">3. Data Disclosure</h5>
              <p>Your data may be shared with:</p>
              <ul class="list-unstyled ms-3">
                <li>• Government agencies (MOHA, MOHR, Immigration Department)</li>
                <li>• Approved foreign recruitment agencies</li>
                <li>• Our business partners strictly for recruitment-related purposes</li>
              </ul>
              <p>We do not sell or trade personal data to third parties.</p>
            </div>

            <!-- Data Protection -->
            <div class="mb-4">
              <h5 class="fw-bold">4. Data Protection</h5>
              <p>
                We implement appropriate security measures (encryption, secure servers) to
                protect personal data against unauthorized access, loss, or misuse.
              </p>
            </div>

            <!-- Data Retention -->
            <div class="mb-4">
              <h5 class="fw-bold">5. Data Retention</h5>
              <p>
                We retain personal data only as long as necessary to fulfill the purposes stated
                or as required by law.
              </p>
            </div>

            <!-- Your Rights -->
            <div class="mb-4">
              <h5 class="fw-bold">6. Your Rights</h5>
              <p>Under PDPA 2010, you have the right to:</p>
              <ul class="list-unstyled ms-3">
                <li>• Access and correct your personal data</li>
                <li>• Withdraw consent to data processing</li>
                <li>• Request deletion of data (subject to legal requirements)</li>
              </ul>
              <p>
                Requests can be made by contacting us at:
                <a href="mailto:info@kfi.agency">info@kfi.agency</a>
              </p>
            </div>

            <!-- Cookies -->
            <div class="mb-4">
              <h5 class="fw-bold">7. Cookies</h5>
              <p>
                Our website may use cookies to improve user experience. You may disable cookies
                in your browser settings, but some features may not work properly.
              </p>
            </div>

            <!-- Updates -->
            <div class="mb-4">
              <h5 class="fw-bold">8. Updates to Privacy Policy</h5>
              <p>
                We may revise this policy from time to time. Any changes will be published on
                this website with a revised effective date.
              </p>
            </div>

          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer" style="background-color: #2381a1;">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

 </footer>
</section>




    <!-- Footer -->

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        AOS.init();
    </script>
    <script>
        // Auto-close drawer when clicking a link
        document.querySelectorAll(".drawer-link").forEach(link => {
            link.addEventListener("click", function() {
                let offcanvasEl = document.querySelector("#mobileNav");
                let bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
                if (bsOffcanvas) bsOffcanvas.hide();
            });
        });
        // Shrinking Navbar on Scroll
        window.addEventListener("scroll", function() {
            let navbar = document.querySelector(".navbar");
            if (window.scrollY > 50) {
                navbar.classList.add("shrink");
            } else {
                navbar.classList.remove("shrink");
            }
        });
    </script>


</body>

</html>
