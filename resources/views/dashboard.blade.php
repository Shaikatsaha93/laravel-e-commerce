<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-primary shadow-sm">
                        <div class="card-body">
                            <h5>Total Products</h5>
                            <h2>{{ $totalProducts }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="bg-white p-4 shadow-sm rounded">
                        <h5>Product Categories Overview</h5>
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-white p-4 shadow-sm rounded">
                        <h5>Recent Products</h5>
                        <ul class="list-group list-group-flush">
                            @foreach($recentProducts as $product)
                                <li class="list-group-item">{{ $product->name }} - ${{ $product->price }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($categoryData->pluck('name')) !!},
                datasets: [{
                    data: {!! json_encode($categoryData->pluck('products_count')) !!},
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0']
                }]
            }
        });
    </script>
</x-app-layout>
