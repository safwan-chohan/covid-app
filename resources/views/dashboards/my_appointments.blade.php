@include('components.header')
 


<section class="ftco-section mt-5">
  <div class="container">
    <h2 class="mb-4">My Appointments</h2>

    @if($appointments->count())
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Hospital</th>
            <th>Email</th>
            <th>Status</th>
            <th>Requested On</th>
          </tr>
        </thead>
        <tbody>
          @foreach($appointments as $appointment)
            <tr>
              <td>{{ $appointment->hospital->name }}</td>
              <td>{{ $appointment->hospital->email }}</td>
              <td>
                <span class="badge 
                  {{ $appointment->status == 'pending' ? 'badge-warning' : 
                     ($appointment->status == 'approved' ? 'badge-success' : 'badge-danger') }}">
                  {{ ucfirst($appointment->status) }}
                </span>
              </td>
              <td>{{ $appointment->created_at->format('d M Y, h:i A') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-muted">You have not requested any appointments yet.</p>
    @endif
  </div>
</section>

@include('components.footer')