@include('components.header')

<div class="hero-v1" style="background: #f8f9fa;">
  <div class="container text-center">
    <h1 class="heading mb-3">Covid-19 Information Center</h1>
    <p class="mb-4">Latest articles, research and awareness guides to keep you safe.</p>
  </div>
</div>

<!-- Carousel Section -->
<div class="site-section">
  <div class="container">
    <div id="covidCarousel" class="carousel slide" data-ride="carousel">
      <ol class="carousel-indicators">
        <li data-target="#covidCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#covidCarousel" data-slide-to="1"></li>
        <li data-target="#covidCarousel" data-slide-to="2"></li>
      </ol>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{ asset('images/hero_1.jpg') }}" class="d-block w-100" alt="Prevention">
          <div class="carousel-caption d-none d-md-block">
            <h5>How to Prevent Covid-19</h5>
            <p>Simple habits like wearing masks, hand washing and distancing can save lives.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{ asset('images/hero_2.jpg') }}" class="d-block w-100" alt="Vaccination">
          <div class="carousel-caption d-none d-md-block">
            <h5>Importance of Vaccination</h5>
            <p>Vaccines reduce the risk of severe illness and hospitalization.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{ asset('images/hero_3.jpg') }}" class="d-block w-100" alt="Awareness">
          <div class="carousel-caption d-none d-md-block">
            <h5>Raising Awareness</h5>
            <p>Spreading correct information helps in reducing the spread of the virus.</p>
          </div>
        </div>
      </div>
      <a class="carousel-control-prev" href="#covidCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </a>
      <a class="carousel-control-next" href="#covidCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
      </a>
    </div>
  </div>
</div>

<!-- Articles Section -->
<div class="site-section bg-light">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-8 mx-auto text-center">
        <h2 class="section-heading">Covid-19 Articles & Research</h2>
        <p class="lead">Stay informed with trusted sources and awareness guides.</p>
      </div>
    </div>

    <div class="row">
      <!-- Article 1 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.cdc.gov/coronavirus/2019-ncov/long-term-effects/index.html" target="_blank" class="thumb d-block mb-2">
            <span class="date">12 Aug, 2023</span>
            <img src="{{ asset('images/article1.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Admin</div>
          <h3><a href="https://www.cdc.gov/coronavirus/2019-ncov/long-term-effects/index.html" target="_blank">Long-Term Effects of Covid-19</a></h3>
          <p>Research shows many patients face lingering symptoms, often called Long Covid...</p>
          <a href="https://www.cdc.gov/coronavirus/2019-ncov/long-term-effects/index.html" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 2 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.who.int/news-room/questions-and-answers/item/coronavirus-disease-(covid-19)-variants-of-sars-cov-2" target="_blank" class="thumb d-block mb-2">
            <span class="date">28 Jul, 2023</span>
            <img src="{{ asset('images/article2.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> WHO News</div>
          <h3><a href="https://www.who.int/news-room/questions-and-answers/item/coronavirus-disease-(covid-19)-variants-of-sars-cov-2" target="_blank">Covid-19 New Variants</a></h3>
          <p>Scientists are closely monitoring emerging variants to understand transmissibility...</p>
          <a href="https://www.who.int/news-room/questions-and-answers/item/coronavirus-disease-(covid-19)-variants-of-sars-cov-2" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 3 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.who.int/campaigns/connecting-the-world-to-combat-coronavirus/healthyathome/mental-health" target="_blank" class="thumb d-block mb-2">
            <span class="date">10 Jun, 2023</span>
            <img src="{{ asset('images/article3.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Health Org</div>
          <h3><a href="https://www.who.int/campaigns/connecting-the-world-to-combat-coronavirus/healthyathome/mental-health" target="_blank">Mental Health During Pandemic</a></h3>
          <p>The pandemic has affected mental health globally. Learn how to manage stress...</p>
          <a href="https://www.who.int/campaigns/connecting-the-world-to-combat-coronavirus/healthyathome/mental-health" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 4 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.cdc.gov/coronavirus/2019-ncov/vaccines/booster-shot.html" target="_blank" class="thumb d-block mb-2">
            <span class="date">05 May, 2023</span>
            <img src="{{ asset('images/article4.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> CDC</div>
          <h3><a href="https://www.cdc.gov/coronavirus/2019-ncov/vaccines/booster-shot.html" target="_blank">Impact of Booster Shots</a></h3>
          <p>Studies show boosters improve immunity against new Covid-19 variants...</p>
          <a href="https://www.cdc.gov/coronavirus/2019-ncov/vaccines/booster-shot.html" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 5 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.cdc.gov/coronavirus/2019-ncov/daily-life-coping/children.html" target="_blank" class="thumb d-block mb-2">
            <span class="date">22 Apr, 2023</span>
            <img src="{{ asset('images/article5.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Health Expert</div>
          <h3><a href="https://www.cdc.gov/coronavirus/2019-ncov/daily-life-coping/children.html" target="_blank">Covid & Children</a></h3>
          <p>Understanding the effects of Covid-19 on children and vaccination benefits...</p>
          <a href="https://www.cdc.gov/coronavirus/2019-ncov/daily-life-coping/children.html" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 6 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://covid19.who.int/" target="_blank" class="thumb d-block mb-2">
            <span class="date">15 Mar, 2023</span>
            <img src="{{ asset('images/article6.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> WHO</div>
          <h3><a href="https://covid19.who.int/" target="_blank">Global Covid Trends</a></h3>
          <p>A look at the global trends of Covid-19 spread and containment efforts...</p>
          <a href="https://covid19.who.int/" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 7 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.ahajournals.org/doi/10.1161/CIRCRESAHA.121.319766" target="_blank" class="thumb d-block mb-2">
            <span class="date">03 Feb, 2023</span>
            <img src="{{ asset('images/article7.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Research Lab</div>
          <h3><a href="https://www.ahajournals.org/doi/10.1161/CIRCRESAHA.121.319766" target="_blank">Covid & Heart Health</a></h3>
          <p>Studies indicate Covid-19 can affect cardiovascular systems long-term...</p>
          <a href="https://www.ahajournals.org/doi/10.1161/CIRCRESAHA.121.319766" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 8 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.nih.gov/about-nih/what-we-do/nih-turning-discovery-into-health/covid-19-recovery" target="_blank" class="thumb d-block mb-2">
            <span class="date">25 Jan, 2023</span>
            <img src="{{ asset('images/article8.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Medical Times</div>
          <h3><a href="https://www.nih.gov/about-nih/what-we-do/nih-turning-discovery-into-health/covid-19-recovery" target="_blank">Post-Covid Recovery</a></h3>
          <p>Rehabilitation steps for patients recovering from Covid-19 symptoms...</p>
          <a href="https://www.nih.gov/about-nih/what-we-do/nih-turning-discovery-into-health/covid-19-recovery" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 9 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.nature.com/subjects/covid-19" target="_blank" class="thumb d-block mb-2">
            <span class="date">10 Jan, 2023</span>
            <img src="{{ asset('images/article9.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Science Daily</div>
          <h3><a href="https://www.nature.com/subjects/covid-19" target="_blank">Covid Research Updates</a></h3>
          <p>Latest findings from labs around the world on Covid-19 developments...</p>
          <a href="https://www.nature.com/subjects/covid-19" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 10 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.osha.gov/coronavirus/safework" target="_blank" class="thumb d-block mb-2">
            <span class="date">28 Dec, 2022</span>
            <img src="{{ asset('images/article10.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Public Health</div>
          <h3><a href="https://www.osha.gov/coronavirus/safework" target="_blank">Covid & Workplace</a></h3>
          <p>Safety guidelines for employees and employers during Covid-19...</p>
          <a href="https://www.osha.gov/coronavirus/safework" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 11 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.who.int/initiatives/pandemic-preparedness" target="_blank" class="thumb d-block mb-2">
            <span class="date">18 Nov, 2022</span>
            <img src="{{ asset('images/article11.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> WHO</div>
          <h3><a href="https://www.who.int/initiatives/pandemic-preparedness" target="_blank">Pandemic Preparedness</a></h3>
          <p>Steps the world can take to prepare for future pandemics...</p>
          <a href="https://www.who.int/initiatives/pandemic-preparedness" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 12 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.nature.com/articles/d41586-021-02391-1" target="_blank" class="thumb d-block mb-2">
            <span class="date">01 Oct, 2022</span>
            <img src="{{ asset('images/article12.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Health Journal</div>
          <h3><a href="https://www.nature.com/articles/d41586-021-02391-1" target="_blank">Covid & Immunity</a></h3>
          <p>Understanding how Covid-19 impacts immunity and vaccine responses...</p>
          <a href="https://www.nature.com/articles/d41586-021-02391-1" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 13 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.bmj.com/content/378/bmj-2022-071425" target="_blank" class="thumb d-block mb-2">
            <span class="date">15 Sep, 2022</span>
            <img src="{{ asset('images/article13.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Doctors Assoc</div>
          <h3><a href="https://www.bmj.com/content/378/bmj-2022-071425" target="_blank">Covid Symptoms in 2022</a></h3>
          <p>How new variants present different sets of symptoms among patients...</p>
          <a href="https://www.bmj.com/content/378/bmj-2022-071425" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 14 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.who.int/news-room/questions-and-answers/item/coronavirus-disease-covid-19-travel-advice-for-the-general-public" target="_blank" class="thumb d-block mb-2">
            <span class="date">25 Aug, 2022</span>
            <img src="{{ asset('images/article14.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Global Health</div>
          <h3><a href="https://www.who.int/news-room/questions-and-answers/item/coronavirus-disease-covid-19-travel-advice-for-the-general-public" target="_blank">Covid & Travel</a></h3>
          <p>Travel guidelines and restrictions during the pandemic era...</p>
          <a href="https://www.who.int/news-room/questions-and-answers/item/coronavirus-disease-covid-19-travel-advice-for-the-general-public" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>

      <!-- Article 15 -->
      <div class="col-md-4 mb-4">
        <div class="post-entry bg-white rounded shadow-sm p-3 h-100">
          <a href="https://www.nature.com/articles/d41586-023-00645-9" target="_blank" class="thumb d-block mb-2">
            <span class="date">05 Aug, 2022</span>
            <img src="{{ asset('images/article15.jpg') }}" class="img-fluid rounded" alt="Article">
          </a>
          <div class="post-meta text-center mb-2"><span class="icon-user"></span> Research Group</div>
          <h3><a href="https://www.nature.com/articles/d41586-023-00645-9" target="_blank">Covid Future Outlook</a></h3>
          <p>Predictions and modeling on how Covid-19 may evolve in the coming years...</p>
          <a href="https://www.nature.com/articles/d41586-023-00645-9" target="_blank" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>
    </div>
  </div>
</div>


@include('components.footer')
