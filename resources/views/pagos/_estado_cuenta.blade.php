{{-- Resumen del estado de cuenta de una matrícula. Recibe $cuenta = $matricula->estadoDeCuenta() --}}
<div class="estadisticas">
    <div class="tarjeta">
        <span class="material-symbols-outlined">receipt_long</span>
        <h3>${{ number_format($cuenta['total_a_pagar'], 0, ',', '.') }}</h3>
        <p>Total a pagar en el año</p>
    </div>
    <div class="tarjeta tarjeta-verde">
        <span class="material-symbols-outlined">payments</span>
        <h3>${{ number_format($cuenta['total_pagado'], 0, ',', '.') }}</h3>
        <p>Pagado</p>
    </div>
    <div class="tarjeta {{ $cuenta['saldo'] > 0 ? 'tarjeta-roja' : 'tarjeta-verde' }}">
        <span class="material-symbols-outlined">{{ $cuenta['saldo'] > 0 ? 'schedule' : 'task_alt' }}</span>
        <h3>${{ number_format($cuenta['saldo'], 0, ',', '.') }}</h3>
        <p>Saldo pendiente</p>
        <small>{{ $cuenta['saldo'] > 0 ? 'Faltan '.count($cuenta['meses_pendientes']).' pensiones' : 'Está al día' }}</small>
    </div>
</div>

<p class="fila-cuenta"><strong>Matrícula:</strong>
    <span class="etiqueta {{ $cuenta['matricula_pagada'] ? 'etiqueta-ok' : 'etiqueta-pendiente' }}">{{ $cuenta['matricula_pagada'] ? 'Pagada' : 'Pendiente' }}</span>
</p>
<p class="fila-cuenta"><strong>Pensiones pagadas:</strong></p>
<div class="lista-meses">
    @forelse ($cuenta['meses_pagados'] as $mes)
        <span class="etiqueta etiqueta-ok">{{ $mes }}</span>
    @empty
        <span class="sub-estudiante">Ninguna todavía</span>
    @endforelse
</div>
<p class="fila-cuenta"><strong>Pensiones pendientes:</strong></p>
<div class="lista-meses">
    @forelse ($cuenta['meses_pendientes'] as $mes)
        <span class="etiqueta etiqueta-pendiente">{{ $mes }}</span>
    @empty
        <span class="sub-estudiante">Ninguna, está al día</span>
    @endforelse
</div>