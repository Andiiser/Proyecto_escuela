{{-- Resumen del estado de cuenta de una matrícula. Recibe $cuenta = $matricula->estadoDeCuenta() --}}
<div class="tarjetas" style="margin-bottom:16px">
    <div class="tarjeta"><span>Total a pagar en el año</span><strong>${{ number_format($cuenta['total_a_pagar'], 0, ',', '.') }}</strong></div>
    <div class="tarjeta"><span>Pagado</span><strong style="color:#166534">${{ number_format($cuenta['total_pagado'], 0, ',', '.') }}</strong></div>
    <div class="tarjeta"><span>Saldo pendiente</span><strong style="color:{{ $cuenta['saldo'] > 0 ? '#991b1b' : '#166534' }}">${{ number_format($cuenta['saldo'], 0, ',', '.') }}</strong></div>
</div>
<p style="font-size:14px">
    <strong>Matrícula:</strong>
    <span class="etiqueta {{ $cuenta['matricula_pagada'] ? 'etiqueta-activa' : 'etiqueta-cancelada' }}">{{ $cuenta['matricula_pagada'] ? 'Pagada' : 'Pendiente' }}</span>
</p>
<p style="font-size:14px"><strong>Pensiones pagadas:</strong>
    @forelse ($cuenta['meses_pagados'] as $mes)
        <span class="etiqueta etiqueta-activa">{{ $mes }}</span>
    @empty
        ninguna
    @endforelse
</p>
<p style="font-size:14px"><strong>Pensiones pendientes:</strong>
    @forelse ($cuenta['meses_pendientes'] as $mes)
        <span class="etiqueta etiqueta-inactivo">{{ $mes }}</span>
    @empty
        ninguna, está al día
    @endforelse
</p>