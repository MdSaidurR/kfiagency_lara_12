@extends('front.layouts.app')

@section('content')
   <div class="main">

<section id="home" >
    <div class="homehero position-relative" style="margin-top:100px;">
    <!-- Image -->
    <img src="{{asset('front-assets/img/hero.jpg')}}" alt="Workforce Solutions"
         class="w-100" style=" height:800px; object-fit: cover;">

    <!-- Full overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
          style="background: rgba(6, 42, 78, 0.9);"></div>

    <!-- Text -->
    <div class="container position-absolute top-50 start-50 translate-middle text-white text-center">
        <h1 class="display-3 fw-bold mb-3">
            Reliable, Compliant & Skilled Workforce Solutions
        </h1>
        <p class="fs-4 mb-5">
            Connecting businesses with trained, job-ready workers while ensuring full
            compliance with Malaysian labor laws.
        </p>
       <button type="button" class=" btn btn-custom  rounded-0" data-bs-toggle="modal" data-bs-target="#manpowerModal">Request Manpower Proposal</button>

    </div>
       <div class="modal" id="manpowerModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content rounded-0">

      <!-- Modal Header -->
      <div class="modal-header rounded-0" style="background-color: #2381a1;">
        <h4 class="modal-title text-white">Client Inquiry Form</h4>
        <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body with form inside a container -->
      <div class="modal-body">
        <div class="container">
        <div id="successAlert" class="alert alert-success alert-dismissible fade show d-none" role="alert">
            <span id="successMessage"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
          <form  id="manpowerForm" action="{{ route('manpower.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <p class="text-center">
                Thank you for your interest in our manpower solutions. Please fill in your details and our team will get back to you shortly.
            </p>

            {{-- Section 1: Company Details --}}
            <h5 class="mb-3 ">Section 1: Company Details</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="company_name" class="form-label">Company Name *</label>
                        <input type="text" name="company_name" id="company_name"
                            class="form-control @error('company_name') is-invalid @enderror"
                            value="{{ old('company_name') }}" placeholder="Enter your company name">
                        @error('company_name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="industry" class="form-label">Industry / Business Sector *</label>
                        <select id="industry" name="industry"
                            class="form-select form-control @error('industry') is-invalid @enderror">
                            <option value="" disabled selected>Choose...</option>
                            <option {{ old('industry')=='Oil & Gas' ? 'selected' : '' }}>Oil & Gas</option>
                            <option {{ old('industry')=='Construction' ? 'selected' : '' }}>Construction</option>
                            <option {{ old('industry')=='Logistics' ? 'selected' : '' }}>Logistics</option>
                            <option {{ old('industry')=='Hospitality' ? 'selected' : '' }}>Hospitality</option>
                            <option {{ old('industry')=='Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                            <option {{ old('industry')=='Others' ? 'selected' : '' }}>Others</option>
                        </select>
                        @error('industry')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="mb-3">
                        <label for="company_location" class="form-label">Company Location *</label>
                        <input type="text" name="company_location" id="company_location"
                            class="form-control @error('company_location') is-invalid @enderror"
                            value="{{ old('company_location') }}" placeholder="Enter your company location">
                        @error('company_location')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Contact Person --}}
            <h5 class="mb-3">Section 2: Contact Person</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_name" class="form-label">Full Name *</label>
                        <input type="text" name="contact_name" id="contact_name"
                            class="form-control @error('contact_name') is-invalid @enderror"
                            value="{{ old('contact_name') }}" placeholder="Enter your full name">
                        @error('contact_name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="designation" class="form-label">Position / Designation</label>
                        <input type="text" name="designation" id="designation"
                            class="form-control @error('designation') is-invalid @enderror"
                            value="{{ old('designation') }}" placeholder="Enter designation">
                        @error('designation')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_email" class="form-label">Email Address *</label>
                        <input type="email" name="contact_email" id="contact_email"
                            class="form-control @error('contact_email') is-invalid @enderror"
                            value="{{ old('contact_email') }}" placeholder="you@example.com">
                        @error('contact_email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_phone" class="form-label">Phone Number *</label>
                        <input type="tel" name="contact_phone" id="contact_phone"
                            class="form-control @error('contact_phone') is-invalid @enderror"
                            value="{{ old('contact_phone') }}" placeholder="+60XXXXXXXXX">
                        @error('contact_phone')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Manpower Needs --}}
            <h5 class="mb-3">Section 3: Manpower Needs</h5>
            <div class="mb-3">
                <label class="form-label d-block">Type of Manpower Required</label>
                @php
                    $selectedTypes = old('manpower_type', []);
                @endphp
                @foreach(['Skilled','Semi-Skilled','Unskilled','Technical','Administrative','Others'] as $type)
                    <div class="form-check form-check-inline">
                        <input type="checkbox" id="{{ strtolower(str_replace(' ', '_', $type)) }}"
                            name="manpower_type[]" value="{{ $type }}"
                            class="form-check-input"
                            {{ in_array($type, $selectedTypes) ? 'checked' : '' }}>
                        <label class="form-check-label" for="{{ strtolower(str_replace(' ', '_', $type)) }}">{{ $type }}</label>
                    </div>
                @endforeach
                @error('manpower_type')
                <span class="text-danger d-block"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="number_workers" class="form-label">Number of Workers Needed (Approx.)</label>
                <input type="text" name="number_workers" id="number_workers"
                    class="form-control @error('number_workers') is-invalid @enderror"
                    value="{{ old('number_workers') }}" placeholder="E.g., 20">
                @error('number_workers')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="additional_notes" class="form-label">Additional Notes / Requirements</label>
                <textarea name="additional_notes" id="additional_notes" rows="4"
                    class="form-control @error('additional_notes') is-invalid @enderror"
                    placeholder="Enter details here">{{ old('additional_notes') }}</textarea>
                @error('additional_notes')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            {{-- Section 4: Consent --}}
            <h5 class="mb-3">Section 4: Consent</h5>
            <div class="form-check mb-4">
                <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" id="consent" name="consent" required>
                <label class="form-check-label" for="consent">
                    I agree to be contacted by <strong> KFI Inovasi Sdn Bhd</strong> regarding my manpower request.
                </label>
                @error('consent')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-color btn-lg rounded-3 text-white">Submit Inquiry</button>
            </div>
        </form>


        <script>
            document.getElementById('manpowerForm').addEventListener('submit', function(e) {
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
                    "Accept": "application/json" // IMPORTANT: tells Laravel we expect JSON
                }
            })
            .then(async res => {
                let data = await res.json();

                if (res.ok && data.success) {
                    let alertBox = document.getElementById('successAlert');
                    let messageSpan = document.getElementById('successMessage');
                    messageSpan.textContent = data.message;
                    alertBox.classList.remove('d-none');

                    form.reset(); // ✅ clear form
                } else if (res.status === 422) {

                    let errors = data.errors;
                    Object.keys(errors).forEach(key => {
                        let input = form.querySelector(`[name="${key}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            let feedback = document.createElement('div');
                            feedback.classList.add('invalid-feedback');
                            feedback.textContent = errors[key][0];
                            input.parentNode.appendChild(feedback);
                        }
                    });
                }
            })
            .catch(err => console.error(err));
        });
</script>


        </div>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer rounded-0" style="background-color: #2381a1;">
        <button type="button" class="btn btn-danger " data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

    </div>
</section>


<section id="highlight">
            <div class="container heading-gap">
                <div class="section-title">Highlights</div>
                <div class="row gx-3 align-items-stretch">

                    <!-- Left Column -->
                    <div class="col-md-6 d-flex">
                        <div class="dot-wrapper w-100 h-100 d-none d-md-flex align-items-center justify-content-center">
                            <img src="{{asset('front-assets/img/highlight.jpg')}}" class="img-fluid" alt="Logo">
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6 d-flex">
                        <div class="row g-3">
                            <!-- Card 1 -->
                            <div class="col-md-6 col-lg-6 d-flex">
                                <div class="card hover-card p-2 position-relative text-center w-100 h-100">
                                    <div class="mb-3">
                                        <img class="img-fluid" src="{{asset('front-assets/img/recruitment.jpg')}}" alt="Hero"
                                            >
                                    </div>
                                    <h5 class="fw-bold">Licensed & Compliant Recruitment</h5>
                                    <div class="overlay"></div>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-6 col-lg-6 d-flex">
                                <div class="card hover-card p-2 position-relative text-center w-100 h-100">
                                    <div class="mb-3">
                                        <img class="img-fluid" src="{{asset('front-assets/img/skilled.png')}}" alt="Hero"
                                            >
                                    </div>
                                    <h5 class="fw-bold">Skilled & Semi-Skilled Workers</h5>
                                    <div class="overlay"></div>
                                </div>
                            </div>

                            <!-- Card 3 -->
                            <div class="col-md-6 col-lg-6 d-flex">
                                <div class="card hover-card p-2 position-relative text-center w-100 h-100">
                                    <div class="mb-3">
                                        <img class="img-fluid" src="{{asset('front-assets/img/transparent.png')}}" alt="Hero">
                                    </div>
                                    <h5 class="fw-bold">Transparent & Ethical Practices</h5>
                                    <div class="overlay"></div>
                                </div>
                            </div>

                            <!-- Card 4 -->
                            <div class="col-md-6 col-lg-6 d-flex">
                                <div class="card hover-card p-2 position-relative text-center w-100 h-100">
                                    <div class="mb-3">
                                        <img class="img-fluid" src="{{asset('front-assets/img/end-to-end.png')}}" alt="Hero"
                                            >
                                    </div>
                                    <h5 class="fw-bold">End-to-End Workforce Solutions</h5>
                                    <div class="overlay"></div>
                                </div>
                                 <div class="quarter-circle"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
</section>


<section id="about">
    <div class="abouthero position-relative">
        <!-- Image -->
        <img src="{{asset('front-assets/img/klm.png')}}" alt="Workforce Solutions" class="w-100">

        <!-- Full overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(6, 42, 78, 0.9);"></div>

        <!-- Text -->
        <div class="container position-absolute top-50 start-50 translate-middle text-white text-center">

           <div class="w-100 h-100 libertinus-serif-display-regular" style="padding-top:100px;">
             <div class="section-title">About</div>
            <h5 class="fw-bold mb-4">Who We Are</h5>

          <p>At KFI Inovasi Sdn Bhd, we are more than a manpower agency—we are your trusted workforce partner. We specialize in the recruitment and placement of foreign skilled and semi-skilled workers across key industries such as manufacturing, F&B, construction, and agriculture.</p>

          <p>We are a proud affiliate to the one of the prominent  licensed manpower agency in Malaysia, established in 2012 and approved by the Ministry of Home Affairs and Ministry of Human Resources, Malaysia. This strong foundation allows us to bring decades of expertise,compliance excellence, and a global recruitment network to every client we serve.</p>
         <h5 class="fw-bold mb-4">Our Commitment</h5>
         <ul>
          <li>Deliver manpower solutions that are tailored to client needs.</li>
          <li>Ensure complete compliance with all labor and immigration regulations.</li>
          <li>Uphold the highest standards of professionalism, ethics, and integrity.</li>
        </ul>
        <h5 class="fw-bold mb-4">Vision</h5>
        <p>To be Malaysia’s most trusted workforce solutions provider by delivering reliable, compliant, and sustainable human resource services.</p>
        <h5 class="fw-bold mb-4">Mission</h5>
        <ul>
          <li>Provide businesses with qualified, trained, and compliant workforce solutions.</li>
          <li>Ensure fair treatment and welfare of workers through ethical practices.</li>
          <li>Offer end-to-end services from recruitment to workforce management.</li>
        </ul>
         </div>
        </div>
    </div>
</section>

<section id="core-value">

  <div class="container heading-gap">
     <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">Core Values</h2>
        <p class="text-muted mb-0">Our foundation built on trust, respect, and responsibility</p>
      </div>
        <div class="row g-3">
          @foreach ( $values as $value)
               <div class="col-md-6 col-lg-4">
                <div class="card card-custom shadow-sm">
                <div class="card-body p-2">

                    <img src="{{ asset('/admin-assets/uploads/service/'.$value->image)}}" alt="Workforce Solutions" class="img-fluid">

                    <h4 class="card-title pt-1">{{$value->title}}</h4>

                    <!-- Text -->
                    <p class="card-text  pb-2">
                    {{$value->subtitle}}
                    </p>
                </div>
                <div class="quarter-circle"></div>
                </div>
            </div>
          @endforeach
       </div>
     </div>
</section>


<section id="services" style="background: #2381a1;">
      <div class="container heading-gap">
     <div class="text-center mb-5">
      <h2 class="fw-bold mb-2 text-white">Our Services</h2>
      <p class="mb-0 text-white">Delivering trusted solutions tailored to meet your needs</p>
    </div>

        <div class="row  g-3">
        @foreach ( $services as $service)
            <div class="col-md-6 col-lg-4">
            <div class="card card-custom shadow-sm">
            <div class="card-body p-2">

            <img src="{{ asset('/admin-assets/uploads/service/'.$service->image)}}" alt="{{$service->title}}" class="img-fluid">

                <h4 class="card-title pt-1"> {{$service->title}} </h4>

                <!-- Text -->
                <p class="card-text  pb-2">
                {{$service->subtitle}}
                </p>
            </div>

            </div>
        </div>
      @endforeach

       </div>
     </div>
</section>

<section id="manpower">
      <div class="container heading-gap">

        <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">Manpower Solutions</h2>
        <p class="text-muted mb-0">We offer flexible models to suit diverse employer needs</p>
      </div>


        <div class="row  g-3">
         <div class="col-md-6 col-lg-4">
        <div class="card card-custom shadow-sm">
          <div class="card-body pt-3">
            <!-- Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#2381a1"
               class="bi bi-briefcase mb-3" viewBox="0 0 16 16" style="margin-top: 80px;">
            <path d="M6.5 0a.5.5 0 0 0-.5.5V2H2a2
                     2 0 0 0-2 2v1h16V4a2 2 0
                     0 0-2-2h-4V.5a.5.5 0 0
                     0-.5-.5h-5zM11 2H5v1h6V2z"/>
            <path d="M0 6v7a2 2 0 0 0 2
                     2h12a2 2 0 0 0 2-2V6H0zm4.5
                     3a.5.5 0 0 1 .5-.5h6a.5.5
                     0 0 1 .5.5V10h-7V9z"/>
          </svg>


            <h4 class="card-title"> Full Outsourcing </h4>

            <!-- Text -->
            <p class="card-text  pb-2">
             End-to-end solutions covering recruitment, documentation, housing, transport, medical, insurance, and worker welfare.
            </p>
          </div>
          <div class="quarter-circle"></div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-custom shadow-sm">
          <div class="card-body pt-3">
            <!-- Icon -->

             <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#2381a1"
                 class="bi bi-diagram-3 mb-3" viewBox="0 0 16 16" style="margin-top: 80px;">
              <path d="M0 2.5A1.5 1.5
                       0 0 1 1.5 1h3A1.5 1.5 0
                       0 1 6 2.5v3A1.5 1.5 0 0 1
                       4.5 7H3v2h2.5A1.5 1.5 0
                       0 1 7 10.5v3A1.5 1.5 0
                       0 1 5.5 15h-4A1.5 1.5 0
                       0 1 0 13.5v-11z"/>
              <path d="M15 2.5A1.5
                       1.5 0 0 0 13.5 1h-3A1.5
                       1.5 0 0 0 9 2.5v3A1.5
                       1.5 0 0 0 10.5 7H13v2h-2.5A1.5
                       1.5 0 0 0 9 10.5v3A1.5 1.5 0 0
                       0 10.5 15h4A1.5 1.5 0 0 0
                       16 13.5v-11z"/>
            </svg>

            <h4 class="card-title"> Partial Outsourcing </h4>

            <p class="card-text  pb-2">
            Recruitment & documentation only. Employer manages housing, transport, and welfare.
            </p>
          </div>

          <!-- Yellow Quarter Circle -->
          <div class="quarter-circle"></div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-custom shadow-sm">
          <div class="card-body pt-3">

            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#2381a1"
               class="bi bi-person-lines-fill mb-3" viewBox="0 0 16 16" style="margin-top: 80px;">
            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6
                     4-1 1-1 1H3zm5-6a3 3 0 1 0
                     0-6 3 3 0 0 0 0 6z"/>
            <path fill-rule="evenodd" d="M11 6.5a.5.5 0 0 1 .5-.5h4a.5.5
                     0 0 1 0 1h-4a.5.5 0 0 1-.5-.5zm.5
                     2.5a.5.5 0 0 0 0 1h4a.5.5 0 0
                     0 0-1h-4zm0 3a.5.5 0 0 0 0
                     1h4a.5.5 0 0 0 0-1h-4z"/>
          </svg>

            <h4 class="card-title"> Direct Sourcing </h4>
            <p class="card-text  pb-2">
              Recruitment under client-approved permits. Employer retains full management while we ensure compliance and reliability.
            </p>
          </div>

          <!-- Yellow Quarter Circle -->
          <div class="quarter-circle"></div>
        </div>
      </div>
       </div>
     </div>
</section>

<section id="process" id="recruitment-process"  style="background:#2381a1;">
  <div class="container heading-gap">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2 text-white">Recruitment Process</h2>
      <p class="mb-0 text-white">Clear milestones from screening to onboarding and beyond.</p>
    </div>

    <div class="position-relative process-timeline">
      <!-- timeline line -->
      <div class="timeline-line d-none d-lg-block"></div>

      <!-- Step 1 -->
      <div class="row g-4 align-items-stretch process-item" >
        <div class="col-lg-6">
          <div class="card h-100 shadow-sm border-0 process-card">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <span class="step-badge me-3">1</span>
                <h5 class="fw-bold mb-0">Pre-Screening & Interviews</h5>
              </div>
              <div class="d-flex align-items-start">
                <i class="bi bi-clipboard-check fs-3 me-3 text-danger"></i>
                <p class="mb-0 text-secondary">
                  Candidates are carefully evaluated and matched to your job requirements.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="row g-4 align-items-stretch flex-lg-row-reverse process-item">
        <div class="col-lg-6">
          <div class="card h-100 shadow-sm border-0 process-card">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <span class="step-badge me-3">2</span>
                <h5 class="fw-bold mb-0">Medical Check-ups</h5>
              </div>
              <div class="d-flex align-items-start">
                <i class="bi bi-heart-pulse fs-3 me-3 text-danger"></i>
                <p class="mb-0 text-secondary">
                  Comprehensive screenings (HIV, blood tests, X-rays) ensure fitness and compliance.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="row g-4 align-items-stretch process-item">
        <div class="col-lg-6">
          <div class="card h-100 shadow-sm border-0 process-card">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <span class="step-badge me-3">3</span>
                <h5 class="fw-bold mb-0">Training & Orientation</h5>
              </div>
              <div class="d-flex align-items-start">
                <i class="bi bi-people fs-3 me-3 text-danger"></i>
                <p class="mb-0 text-secondary">
                  Structured training and cultural orientation ensure smooth integration.
                </p>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Step 4 -->
      <div class="row g-4 align-items-stretch flex-lg-row-reverse process-item">
        <div class="col-lg-6">
          <div class="card h-100 shadow-sm border-0 process-card">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <span class="step-badge me-3">4</span>
                <h5 class="fw-bold mb-0">Follow-Up & Feedback</h5>
              </div>
              <div class="d-flex align-items-start">
                <i class="bi bi-chat-dots fs-3 me-3 text-danger"></i>
                <p class="mb-0 text-secondary">
                  Ongoing support with feedback loops and client check-ins to maintain quality.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section  id="network" >
  <div class="container heading-gap">
    <!-- Title -->
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-2">Recruitment Network</h2>
      <p class="text-muted">Our recruitment spans across Asia, sourcing from trusted partners in:</p>
    </div>

    <!-- Country Grid -->
    <div class="row g-4 justify-content-center">

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
            <img src="https://flagcdn.com/id.svg" alt="Indonesia Flag"
         class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">Indonesia</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
            <img src="https://flagcdn.com/in.svg" alt="India Flag" class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">India</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
            <img src="https://flagcdn.com/lk.svg" alt="Sri Lanka Flag" class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">Sri Lanka</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
               <img src="https://flagcdn.com/kh.svg" alt="Cambodia Flag" class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">Cambodia</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
             <img src="https://flagcdn.com/vn.svg" alt="Vietnam Flag" class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">Vietnam</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
            <img src="https://flagcdn.com/ph.svg" alt="Philippines Flag" class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">Philippines</h5>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100 text-center p-4 hover-card">
          <div class="mb-3">
            <img src="https://flagcdn.com/bd.svg" alt="Bangladesh Flag" class="img-fluid border" style="width: 50px; height: auto;">
          </div>
          <h5 class="fw-bold">Bangladesh</h5>
        </div>
      </div>
    </div>

    <!-- Growing Note -->
    <div class="text-center mt-5">
      <p class="fw-semibold text-muted fst-italic">…and growing to meet industry demand.</p>
    </div>
  </div>
</section>

<section id="team"  style="background: #2381a1;">
    <div class="container heading-gap">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-white">Our Team</h2>
            <p class="text-white">Our leadership team brings years of expertise in manpower solutions, compliance, and recruitment.</p>
        </div>

        <!-- Team Grid -->
        <div class="row g-4 justify-content-center">

             <!-- Team Member 2 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">

            </div>

            <!-- Team Member 1 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 text-center shadow-sm border-0 hover-card">
                    <div class="card-body">
                        <div class="mb-3">
                            <img src="{{asset('front-assets/img/ahmad.png')}}" alt="Ahmad Khusairi Mahmood" class="img-fluid">
                        </div>
                        <h5 class="card-title fw-bold">Ahmad Khusairi Mahmood</h5>
                        <p class="text-muted">Expert in manpower solutions</p>
                        <p class="text-muted">khusairi@kfi.agency</p>

                    </div>
                </div>
            </div>


            <!-- Team Member 3 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 text-center shadow-sm border-0 hover-card">
                    <div class="card-body">
                        <div class="mb-3">
                             <img src="{{asset('front-assets/img/farina.jpg')}}" alt="Ahmad Khusairi Mahmood" class="img-fluid">
                        </div>
                        <h5 class="card-title fw-bold">Nur Farina Khalil</h5>
                        <p class="text-muted">Recruitment & HR management</p>
                        <p class="text-muted">farina@kfi.agency</p>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">

            </div>
        </div>
    </div>
</section>

<section id="fqa">
    <div class="container heading-gap">
    <h2 class="mb-4 text-center">Manpower Agency FAQ (Malaysia)</h2>

  <div class="accordion" id="faqAccordion">
    <h5 class="fw-bold  pb-2" style="color:#2381a1;">1. General Questions</h5>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq1-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
          What services does your agency provide?
        </button>
      </h2>
      <div id="faq1" class="accordion-collapse collapse" aria-labelledby="faq1-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          A: We provide end-to-end manpower solutions including worker sourcing, screening, documentation, quota application,
          work permit processing, and post-deployment support.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq2-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
         Which industries do you supply manpower for?
        </button>
      </h2>
      <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faq2-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          A: We serve key sectors such as manufacturing, construction, plantation, services, and hospitality. Custom recruitment
          solutions are available based on client needs.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq3-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
         Do you recruit both local and foreign workers?
        </button>
      </h2>
      <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faq3-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          A: Yes. We recruit local Malaysian talent as well as foreign workers from approved source countries in compliance with Ministry of Human Resources (MOHR) guidelines.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq4-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
         Are you licensed by the Malaysian government?
        </button>
      </h2>
      <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faq4-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
         A: Yes. We are a licensed Private Employment Agency under the Private Employment Agencies Act 1981, approved by the Ministry of Home Affairs (MOHA) and the Ministry of Human Resources (MOHR) via our affliates.
        </div>
      </div>
    </div>

  </div>


  <div class="accordion mt-3" id="faqAccordion1">
    <h5 class="fw-bold  pb-2" style="color:#2381a1;">2. For Employers / Clients</h5>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq5-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
          What is the process for hiring workers through your agency?
        </button>
      </h2>
      <div id="faq5" class="accordion-collapse collapse" aria-labelledby="faq5-heading" data-bs-parent="#faqAccordion1">
        <div class="accordion-body">
          <p><strong>A: Our process includes:</strong></p>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Client consultation to understand requirements.</li>
                <li class="list-group-item">Sourcing candidates from our network.</li>
                <li class="list-group-item">Screening and shortlisting.</li>
                <li class="list-group-item">Managing quota application and work permit processing.</li>
                <li class="list-group-item">Deployment and onboarding of workers.</li>
            </ul>
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq6-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
         Q: How long does it take to deploy workers?
        </button>
      </h2>
      <div id="faq6" class="accordion-collapse collapse" aria-labelledby="faq6-heading" data-bs-parent="#faqAccordion1">
        <div class="accordion-body">
          A: Deployment time depends on quota approval, worker availability, and medical/immigration clearance.
          On average, foreign worker deployment takes 6–12 weeks from approval.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq7-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7" aria-expanded="false" aria-controls="faq7">
         Q: What are the costs and fees involved?
        </button>
      </h2>
      <div id="faq7" class="accordion-collapse collapse" aria-labelledby="faq7-heading" data-bs-parent="#faqAccordion1">
        <div class="accordion-body">
         A: We provide a transparent cost breakdown including government levies, medical, insurance, and service fees.
          No hidden charges are applied. A formal quotation is provided for client approval.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq8-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8" aria-expanded="false" aria-controls="faq8">
         Q: Can you handle quota application and work permit processing?
        </button>
      </h2>
      <div id="faq8" class="accordion-collapse collapse" aria-labelledby="faq8-heading" data-bs-parent="#faqAccordion1">
        <div class="accordion-body">
          A: Yes. We manage the entire process including quota applications, visa approvals, and work permit renewals,
           ensuring full compliance with Malaysian regulations.
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq9-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9" aria-expanded="false" aria-controls="faq9">
         Q: Do you provide replacement workers if someone leaves early?
        </button>
      </h2>
      <div id="faq9" class="accordion-collapse collapse" aria-labelledby="faq9-heading" data-bs-parent="#faqAccordion1">
        <div class="accordion-body">
          A: Yes. We offer a replacement policy subject to the terms of our service agreement.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq10-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10" aria-expanded="false" aria-controls="faq10">
         Q: How do you ensure worker quality and compliance?
        </button>
      </h2>
      <div id="faq10" class="accordion-collapse collapse" aria-labelledby="faq10-heading" data-bs-parent="#faqAccordion1">
        <div class="accordion-body">
          A: We conduct background checks, skills assessments, and medical screening. We also work only
          with approved source-country agencies to ensure ethical recruitment.
        </div>
      </div>
    </div>

  </div>

  <div class="accordion mt-3" id="faqAccordion2">
    <h5 class="fw-bold  pb-2" style="color:#2381a1;">3. For Job Seekers / Workers</h5>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq11-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11" aria-expanded="false" aria-controls="faq11">
         Q: How can I apply to work through your agency?
        </button>
      </h2>
      <div id="faq11" class="accordion-collapse collapse" aria-labelledby="faq11-heading" data-bs-parent="#faqAccordion2">
        <div class="accordion-body">

          A: You can apply by submitting your details through our website, visiting our office, or contacting us via WhatsApp.

        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq12-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12" aria-expanded="false" aria-controls="faq12">
        Q: Which countries do you recruit from?
        </button>
      </h2>
      <div id="faq12" class="accordion-collapse collapse" aria-labelledby="faq12-heading" data-bs-parent="#faqAccordion2">
        <div class="accordion-body">
         A: We recruit from MOHR-approved source countries such as Indonesia, Bangladesh, Nepal, India,
         and others, depending on sector and client requirements.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq13-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq13" aria-expanded="false" aria-controls="faq13">
         Q: What kind of jobs are available?
        </button>
      </h2>
      <div id="faq13" class="accordion-collapse collapse" aria-labelledby="faq13-heading" data-bs-parent="#faqAccordion2">
        <div class="accordion-body">
         A: Jobs are available in manufacturing, construction, services, plantation, and hospitality sectors.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq14-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq14" aria-expanded="false" aria-controls="faq14">
         Q: What support do you provide after deployment?
        </button>
      </h2>
      <div id="faq14" class="accordion-collapse collapse" aria-labelledby="faq14-heading" data-bs-parent="#faqAccordion2">
        <div class="accordion-body">
          A: A: We provide post-deployment support including contract clarification, welfare monitoring,
          and assistance in case of disputes or emergencies.
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq15-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq15" aria-expanded="false" aria-controls="faq15">
         Q: : How can workers raise a complaint or report an issue?
        </button>
      </h2>
      <div id="faq15" class="accordion-collapse collapse" aria-labelledby="faq15-heading" data-bs-parent="#faqAccordion2">
        <div class="accordion-body">
          A: Workers can contact our grievance hotline or visit our office to report issues. We also provide
           assistance for lodging complaints with the Labour Department (JTK) if required.
        </div>
      </div>
    </div>

  </div>

  <div class="accordion mt-3" id="faqAccordion3">
    <h5 class="fw-bold  pb-2" style="color:#2381a1;">4. Compliance & Legal</h5>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq16-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq16" aria-expanded="false" aria-controls="faq16">
         Q: What licenses and approvals do you hold?
        </button>
      </h2>
      <div id="faq16" class="accordion-collapse collapse" aria-labelledby="faq16-heading" data-bs-parent="#faqAccordion3">
        <div class="accordion-body">

          A: We hold a valid Private Employment Agency License via our affliate and this is issued by the
           Department of Labour (Jabatan Tenaga Kerja Semenanjung Malaysia) and are authorized under MOHA/MOHR guidelines.

        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq17-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq17" aria-expanded="false" aria-controls="faq17">
        Q: How do you ensure ethical recruitment practices?
        </button>
      </h2>
      <div id="faq17" class="accordion-collapse collapse" aria-labelledby="faq17-heading" data-bs-parent="#faqAccordion3">
        <div class="accordion-body">
         A: We ensure workers are deployed under fair contracts with clear terms and conditions.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq18-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq18" aria-expanded="false" aria-controls="faq18">
         Q: How do you protect personal data submitted through the website?
        </button>
      </h2>
      <div id="faq18" class="accordion-collapse collapse" aria-labelledby="faq18-heading" data-bs-parent="#faqAccordion3">
        <div class="accordion-body">
         A: All personal data is processed in accordance with the Personal Data Protection Act (PDPA) 2010. We use secure
          systems to store and protect data from unauthorized access.
        </div>
      </div>
    </div>
  </div>

  <div class="accordion mt-3" id="faqAccordion4">
    <h5 class="fw-bold  pb-2" style="color:#2381a1;">5. Practical & Contact</h5>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq19-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq19" aria-expanded="false" aria-controls="faq19">
         Q: What are your working hours?
        </button>
      </h2>
      <div id="faq19" class="accordion-collapse collapse" aria-labelledby="faq19-heading" data-bs-parent="#faqAccordion4">
        <div class="accordion-body">

         A: Monday – Friday: 9:00 AM – 6:00 PM. Saturday: By appointment. Closed on Sundays and public holidays.

        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq20-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq20" aria-expanded="false" aria-controls="faq20">
        Q: How can I contact you?
        </button>
      </h2>
      <div id="faq20" class="accordion-collapse collapse" aria-labelledby="faq20-heading" data-bs-parent="#faqAccordion4">
        <div class="accordion-body">
         <p><strong>A: You can contact us via:</strong></p>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">📞 Phone: <a href="tel:+60167023664">+60 16-702 3664 (Farina)</a>, <a href="tel:+60126957458">+60 12 695 7458 (Khusairi)</a></li>
                <li class="list-group-item">📧 Email: <a href="mailto:info@example.com">info@kfi.agency</a></li>
                <li class="list-group-item">💬 WhatsApp: <a href="https://wa.me/60167023664" target="_blank">Chat with us</a></li>
            </ul>
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq21-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq21" aria-expanded="false" aria-controls="faq21">
        Q: Do you offer online consultations or meetings?
        </button>
      </h2>
      <div id="faq21" class="accordion-collapse collapse" aria-labelledby="faq21-heading" data-bs-parent="#faqAccordion4">
        <div class="accordion-body">
         A: Yes. You can request a virtual consultation via Zoom, Google Meet, or WhatsApp video call.
        </div>
      </div>
    </div>
  </div>


</div>
</section>

</div>
@endsection
