@include('components.header')
 


<section class="ftco-section mt-5">
  <div class="container">
    <h2>Patients Eligible for Covid Result Update</h2>

    @if($appointments->count())
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Patient Name</th>
            <th>Email</th>
            <th>Total Doses</th>
            <th>Covid Result</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($appointments as $appointment)
            <tr>
              <td>{{ $appointment->patient->name }}</td>
              <td>{{ $appointment->patient->email }}</td>
              <td>{{ $appointment->patient->vaccines->count() }}/2</td>
              <td>
                @if($appointment->covid_result)
                  <span class="badge {{ $appointment->covid_result == 'Positive' ? 'badge-danger' : 'badge-success' }}">
                    {{ $appointment->covid_result }}
                  </span>
                @else
                  <span class="text-muted">Not Updated</span>
                @endif
              </td>
              <td>
                <form action="{{ route('hospital.update.result', $appointment->id) }}" method="POST">
                  @csrf
                  <select name="covid_result" class="form-control form-control-sm d-inline-block" style="width: 120px;" required>
                    <option value="">--Select--</option>
                    <option value="Positive" {{ $appointment->covid_result == 'Positive' ? 'selected' : '' }}>Positive</option>
                    <option value="Negative" {{ $appointment->covid_result == 'Negative' ? 'selected' : '' }}>Negative</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-muted">No eligible patients found.</p>
    @endif

 </div>
</section>

@include('components.footer')