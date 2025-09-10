
@include('components.header')
    

    

<section class="ftco-section mt-5">
  <div class="container">
    <h2 class="section-heading mb-4">All Registered Patients</h2>

    @if($patients->count())
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Patient Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Hospital(s)</th>
            <th>Hospital Email(s)</th>
          </tr>
        </thead>
        <tbody>
          @foreach($patients as $patient)
            <tr>
              <td>{{ $patient->name }}</td>
              <td>{{ $patient->email }}</td>
              <td>{{ $patient->address ?? 'N/A' }}</td>
              <td>
                @foreach($patient->appointments as $appt)
                  <span class="badge badge-primary">
                    {{ $appt->hospital->name ?? 'Unknown' }}
                  </span><br>
                @endforeach
              </td>
              <td>
                @foreach($patient->appointments as $appt)
                  <span class="badge badge-primary">
                    {{ $appt->hospital->email ?? 'N/A' }}
                  </span><br>
                @endforeach
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-muted">No patients registered yet.</p>
    @endif
  </div>
</section>



<section class="ftco-section mt-5">
  <div class="container">
    <h2 class="section-heading mb-4">All Registered Hospitals</h2>

    @if($hospitals->count())
      <div class="table-responsive">
        <table class="table table-bordered ">
          <thead class="thead-light">
            <tr>
              <th>#</th>
              <th>Hospital Name</th>
              <th>Email</th>
              <th>Location</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody>
            @foreach($hospitals as $index => $hospital)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $hospital->name }}</td>
                <td>{{ $hospital->email }}</td>
                <td>{{ $hospital->location ?? 'Not provided' }}</td>
                <td>{{ $hospital->created_at->format('d-m-Y') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <p class="text-muted text-center">No hospitals registered yet.</p>
    @endif
  </div>
</section>

<section class="ftco-section mt-5">
  <div class="container">
   <h2 class="section-heading mt-5">Vaccine Stock</h2>

@if($vaccineStocks->count())
<table class="table table-bordered table-striped">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>Hospital Name</th>
            <th>Vaccine Name</th>
            <th>Available Quantity</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vaccineStocks as $index => $stock)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $stock->hospital->name ?? 'Unknown' }}</td>
            <td>{{ $stock->vaccine_name }}</td>
            <td>{{ $stock->available_quantity }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p class="text-muted">No vaccine stock available.</p>
@endif
  </div>
</section>

<section class="ftco-section mt-5">
<div class="container mt-5">

    <!-- Pending Hospitals -->
    <h2 class="section-heading mb-4">Pending Hospitals</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($pendingHospitals->count())
    <div class="table-responsive mb-5">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Hospital Name</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingHospitals as $index => $hospital)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $hospital->name }}</td>
                    <td>{{ $hospital->email }}</td>
                    <td>{{ $hospital->location ?? 'Not provided' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.hospital.approve', $hospital->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="text-muted">No pending hospitals.</p>
    @endif

    <!-- Approved Hospitals -->
    <h2 class="section-heading mb-4">Approved Hospitals</h2>
    @if($hospitals->count())
    <div class="table-responsive mb-5">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Hospital Name</th>
                    <th>Email</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hospitals as $index => $hospital)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $hospital->name }}</td>
                    <td>{{ $hospital->email }}</td>
                    <td>{{ $hospital->location ?? 'Not provided' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="text-muted">No approved hospitals.</p>
    @endif
</div>
</section>



<section class="ftco-section mt-5">
<div class="container mt-5">
<h2 class="section-heading mb-4">Patients COVID Test Results</h2>

@if($patientsResults->count())
<div class="table-responsive mb-5">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Hospital</th>
                <th>Test Result</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patientsResults as $index => $patient)
                @foreach($patient->appointments as $appt)
                <tr>
                    <td>{{ $loop->parent->iteration }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->email }}</td>
                    <td>{{ $appt->hospital->name ?? 'Unknown' }}</td>
                    <td>
                        @if(isset($appt->covid_result) && trim($appt->covid_result) !== '')
                            <span class="badge {{ strtolower(trim($appt->covid_result)) == 'positive' ? 'bg-danger' : 'bg-success' }}">
                                {{ ucfirst(trim($appt->covid_result)) }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Pending</span>
                        @endif
                    </td>


                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
@else
<p class="text-muted">No patient results available.</p>
@endif
</div>
</section>





    <!-- MAIN -->
    
<div class="site-section stats">
  <div class="container">
    <div class="row mb-3">
      <div class="col-lg-7 text-center mx-auto">
        <h2 class="section-heading">Coronavirus Statistics</h2>
        <p>Latest global statistics about COVID-19 cases, recoveries, and fatalities.</p>
      </div>
    </div>
    <div class="row"> 
      <div class="col-lg-4">
        <div class="data">
          <span class="icon text-primary">
            <span class="flaticon-virus"></span>
          </span>
          <strong class="d-block number">14,112,077</strong>
          <span class="label">Active Cases</span>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="data">
          <span class="icon text-primary">
            <span class="flaticon-virus"></span>
          </span>
          <strong class="d-block number">595,685</strong>
          <span class="label">Deaths</span>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="data">
          <span class="icon text-primary">
            <span class="flaticon-virus"></span>
          </span>
          <strong class="d-block number">8,397,665</strong>
          <span class="label">Recovered Cases</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <figure class="img-play-vid">
          <img src="{{ asset('images/hero_1.jpg') }}" alt="COVID-19 Awareness Video" class="img-fluid">
          <div class="absolute-block d-flex">
            <span class="text">Watch the Video</span>
            <a href="https://www.youtube.com/watch?v=9pVy8sRC440" data-fancybox class="btn-play">
              <span class="icon-play"></span>
            </a>
          </div>
        </figure>
      </div>
      <div class="col-lg-5 ml-auto">
        <h2 class="mb-4 section-heading">What is Coronavirus?</h2>
        <p>Coronavirus (COVID-19) is a contagious virus that primarily spreads through respiratory droplets. It can cause mild to severe respiratory illness.</p>
        <ul class="list-check list-unstyled mb-5">
          <li>Symptoms include fever, cough, and shortness of breath</li>
          <li>Can spread easily from person to person</li>
          <li>Prevention is key to controlling the pandemic</li>
        </ul>
        <p><a href="#" class="btn btn-primary">Learn more</a></p>
      </div>
    </div>
  </div>
</div>

<div class="container pb-5">
  <div class="row">
    <div class="col-lg-3">
      <div class="feature-v1 d-flex align-items-center">
        <div class="icon-wrap mr-3">
          <span class="flaticon-protection"></span>
        </div>
        <div>
          <h3>Protection</h3>
          <span class="d-block">Wear masks and sanitize hands regularly.</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="feature-v1 d-flex align-items-center">
        <div class="icon-wrap mr-3">
          <span class="flaticon-patient"></span>
        </div>
        <div>
          <h3>Prevention</h3>
          <span class="d-block">Maintain social distancing and avoid crowded places.</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="feature-v1 d-flex align-items-center">
        <div class="icon-wrap mr-3">
          <span class="flaticon-hand-sanitizer"></span>
        </div>
        <div>
          <h3>Treatments</h3>
          <span class="d-block">Follow medical guidance if infected, no self-medication.</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="feature-v1 d-flex align-items-center">
        <div class="icon-wrap mr-3">
          <span class="flaticon-virus"></span>
        </div>
        <div>
          <h3>Symptoms</h3>
          <span class="d-block">Common symptoms include fever, cough, fatigue, and loss of taste.</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-section bg-primary-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="row">
          <div class="col-6 col-lg-6 mt-lg-5">
            <div class="media-v1 bg-1">
              <div class="icon-wrap">
                <span class="flaticon-stay-at-home"></span>
              </div>
              <div class="body">
                <h3>Stay at home</h3>
                <p>Limit outings to essential needs only.</p>
              </div>
            </div>
            <div class="media-v1 bg-1">
              <div class="icon-wrap">
                <span class="flaticon-patient"></span>
              </div>
              <div class="body">
                <h3>Wear facemask</h3>
                <p>Always wear a mask in public or crowded places.</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-lg-6">
            <div class="media-v1 bg-1">
              <div class="icon-wrap">
                <span class="flaticon-social-distancing"></span>
              </div>
              <div class="body">
                <h3>Keep social distancing</h3>
                <p>Maintain at least 6 feet distance from others.</p>
              </div>
            </div>
            <div class="media-v1 bg-1">
              <div class="icon-wrap">
                <span class="flaticon-hand-washing"></span>
              </div>
              <div class="body">
                <h3>Wash your hands</h3>
                <p>Wash hands frequently with soap for 20 seconds.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5 ml-auto">
        <h2 class="section-heading mb-4">How to Prevent Coronavirus?</h2>
        <p>Preventive measures help reduce the risk of infection and save lives.</p>
        <ul class="list-check list-unstyled mb-5">
          <li>Practice good hand hygiene</li>
          <li>Wear a mask in public</li>
          <li>Maintain physical distance</li>
        </ul>
        <p><a href="#" class="btn btn-primary">Read more about prevention</a></p>
      </div>
    </div>
  </div>
</div>

<div class="site-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7 mx-auto text-center">
        <span class="subheading">Protect Yourself</span>
        <h2 class="mb-4 section-heading">How To Protect Yourself</h2>
        <p>Follow these guidelines to reduce the risk of COVID-19 infection for yourself and your loved ones.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-6 ">
        <div class="row mt-5 pt-5">
          <div class="col-lg-6 do">
            <h3>You should do</h3>
            <ul class="list-unstyled check">
              <li>Stay at home</li>
              <li>Wear mask</li>
              <li>Use sanitizer</li>
              <li>Disinfect your home</li>
              <li>Wash your hands</li>
              <li>Self-isolate if sick</li>
            </ul>
          </div>
          <div class="col-lg-6 dont">
            <h3>You should avoid</h3>
            <ul class="list-unstyled cross">
              <li>Avoid infected people</li>
              <li>Avoid unnecessary travel</li>
              <li>Avoid handshakes</li>
              <li>Avoid touching surfaces in public</li>
              <li>Don't touch your face</li>
              <li>Avoid crowded areas</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="{{ asset('images/protect.png') }}" alt="Protection tips" class="img-fluid">
      </div>
    </div>
  </div>
</div>

<div class="site-section bg-primary-light">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7 mx-auto text-center">
        <h2 class="mb-4 section-heading">Symptoms of Coronavirus</h2>
        <p>Recognize the most common symptoms of COVID-19 to seek timely medical care.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="symptom d-flex">
          <div class="img">
            <img src="{{ asset('images/symptom_high-fever.png') }}" alt="High Fever" class="img-fluid">
          </div>
          <div class="text">
            <h3>High Fever</h3>
            <p>Persistent fever above 100°F (37.8°C) is a common symptom of COVID-19.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="symptom d-flex">
          <div class="img">
            <img src="{{ asset('images/symptom_cough.png') }}" alt="Cough" class="img-fluid">
          </div>
          <div class="text">
            <h3>Cough</h3>
            <p>Dry cough and throat irritation are commonly reported by infected individuals.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="symptom d-flex">
          <div class="img">
            <img src="{{ asset('images/symptom_sore-troath.png') }}" alt="Sore Throat" class="img-fluid">
          </div>
          <div class="text">
            <h3>Sore Throat</h3>
            <p>Some patients experience mild to severe throat pain or discomfort.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="symptom d-flex">
          <div class="img">
            <img src="{{ asset('images/symptom_headache.png') }}" alt="Headache" class="img-fluid">
          </div>
          <div class="text">
            <h3>Headache</h3>
            <p>Headaches and body fatigue are common COVID-19 symptoms.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7 mx-auto text-center">
        <h2 class="mb-4 section-heading">News &amp; Articles</h2>
        <p>Stay updated with the latest news and research on COVID-19.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4">
        <div class="post-entry">
          <a href="#" class="thumb">
            <span class="date">30 Jul, 2025</span>
            <img src="{{ asset('images/hero_1.jpg') }}" alt="COVID Spread" class="img-fluid">
          </a>
          <div class="post-meta text-center">
            <a href="#"><span class="icon-user"></span><span>Admin</span></a>
            <a href="#"><span class="icon-comment"></span><span>3 Comments</span></a>
          </div>
          <h3><a href="#">COVID-19: How the Virus Spreads</a></h3>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="post-entry">
          <a href="#" class="thumb">
            <span class="date">28 Jul, 2025</span>
            <img src="{{ asset('images/hero_2.jpg') }}" alt="Vaccination Campaign" class="img-fluid">
          </a>
          <div class="post-meta text-center">
            <a href="#"><span class="icon-user"></span><span>Admin</span></a>
            <a href="#"><span class="icon-comment"></span><span>5 Comments</span></a>
          </div>
          <h3><a href="#">Global COVID-19 Vaccination Updates</a></h3>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="post-entry">
          <a href="#" class="thumb">
            <span class="date">25 Jul, 2025</span>
            <img src="{{ asset('images/hero_1.jpg') }}" alt="Preventive Measures" class="img-fluid">
          </a>
          <div class="post-meta text-center">
            <a href="#"><span class="icon-user"></span><span>Admin</span></a>
            <a href="#"><span class="icon-comment"></span><span>2 Comments</span></a>
          </div>
          <h3><a href="#">Top 10 COVID-19 Preventive Measures</a></h3>
        </div>
      </div>
    </div>
  </div>
</div>

    @include('components.footer')