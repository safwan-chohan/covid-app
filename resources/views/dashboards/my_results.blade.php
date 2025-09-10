@include('components.header')
 

<section class="ftco-section mt-5">
  <div class="container">
    <h2 class="mb-4">My Covid-19 Results</h2>

    @if($results->count())
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Patient Name</th>
            <th>Patient Email</th>
            <th>Hospital</th>
            <th>Hospital Email</th>
            <th>Status</th>
            <th>Covid Result</th>
            <th>Updated On</th>
          </tr>
        </thead>
        <tbody>
          @foreach($results as $result)
            <tr>
              <td>{{ $result->patient->name }}</td>
              <td>{{ $result->patient->email }}</td>
              <td>{{ $result->hospital->name }}</td>
              <td>{{ $result->hospital->email }}</td>
              <td>
                <span class="badge 
                  {{ $result->status == 'pending' ? 'badge-warning' : 
                     ($result->status == 'approved' ? 'badge-success' : 'badge-danger') }}">
                  {{ ucfirst($result->status) }}
                </span>
              </td>
              <td>
                @if($result->covid_result)
                  <span class="badge {{ $result->covid_result == 'Positive' ? 'badge-danger' : 'badge-success' }}">
                    {{ $result->covid_result }}
                  </span>
                @else
                  <span class="text-muted">Not Updated</span>
                @endif
              </td>
              <td>{{ $result->updated_at->format('d M Y, h:i A') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-muted">No Covid-19 results available yet.</p>
    @endif
  </div>
</section>


@include('components.footer')


