@extends('layouts.app')

@section('content')
<div class="section-body">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="card shadow-sm">
                <div class="card-header"><h4 class="text-dark">Volumen de Equipos por Marca</h4></div>
                <div class="card-body"><canvas id="chartVolumen"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card shadow-sm">
                <div class="card-header"><h4 class="text-dark">Balance Financiero por Marca ($)</h4></div>
                <div class="card-body"><canvas id="chartFinanciero"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = @json($datosGrafica);
    const marcas = Object.keys(rawData);
    const cantidades = marcas.map(m => rawData[m].cantidad);
    const compras = marcas.map(m => rawData[m].inversion);
    const ventas = marcas.map(m => rawData[m].venta);

    // Gráfica 1: Volumen
    new Chart(document.getElementById('chartVolumen'), {
        type: 'pie',
        data: {
            labels: marcas,
            datasets: [{ data: cantidades, backgroundColor: ['#0b5fa5', '#fc544b', '#47c363', '#3abaf4', '#6777ef'] }]
        }
    });

    // Gráfica 2: Financiero comparativo
    new Chart(document.getElementById('chartFinanciero'), {
        type: 'bar',
        data: {
            labels: marcas,
            datasets: [
                { label: 'Costo Compra', data: compras, backgroundColor: '#fc544b' },
                { label: 'Precio Venta', data: ventas, backgroundColor: '#47c363' }
            ]
        }
    });
</script>
@endsection