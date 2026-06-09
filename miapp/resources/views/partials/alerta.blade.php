{{-- El fragmento resources/views/partials/alerta.blade.php: --}}
<div class="alerta alerta-{{ $tipo }}">
    {{ $mensaje ?? 'Operacion completada.' }}
</div>
