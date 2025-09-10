@include('components.header')
 


<section class="ftco-section mt-5">
  <div class="container">
    <h2 class="section-heading mb-5" >Vaccine Stock</h2>

    @if($stocks->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Vaccine Name</th>
                    <th>Available Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stocks as $stock)
                    <tr>
                        <td>{{ $stock->vaccine_name }}</td>
                        <td>{{ $stock->available_quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">No stock available.</p>
    @endif
</div>
</section>

@include('components.footer')