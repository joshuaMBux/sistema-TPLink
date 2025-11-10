@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Prueba de Deuda Cliente</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="cliente_id" class="form-label">ID del Cliente</label>
                        <input type="number" class="form-control" id="cliente_id" value="1" min="1">
                    </div>
                    <button type="button" class="btn btn-primary" onclick="probarDeuda()">
                        Probar Consulta de Deuda
                    </button>
                    
                    <div id="resultado" class="mt-4" style="display: none;">
                        <h6>Resultado:</h6>
                        <pre id="resultado-json"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function probarDeuda() {
    const clienteId = document.getElementById('cliente_id').value;
    
    if (!clienteId) {
        alert('Por favor ingresa un ID de cliente');
        return;
    }
    
    fetch(`/finanzas/promesas-pago/cliente/${clienteId}/deuda`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('resultado').style.display = 'block';
            document.getElementById('resultado-json').textContent = JSON.stringify(data, null, 2);
        })
        .catch(error => {
            document.getElementById('resultado').style.display = 'block';
            document.getElementById('resultado-json').textContent = 'Error: ' + error.message;
        });
}
</script>
@endsection
