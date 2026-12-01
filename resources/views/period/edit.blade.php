@extends('layouts.maintemplate')
@php
 $isCanceled = $period->status === 'Anulado';
 $isExpired = Carbon\Carbon::parse($period->end_date)->lt(Carbon\Carbon::today());
 $isReadOnly = $isCanceled || $isExpired;
 $savedDates = $perioddays->map(fn ($day) => Carbon\Carbon::parse($day->date)->toDateString())->all();
 $savedQuantities = $perioddays->pluck('quantity')->all();
 $scheduledDates = $isReadOnly ? $savedDates : (array) old('listdate', $savedDates);
 $scheduledQuantities = $isReadOnly ? $savedQuantities : (array) old('listcantidad', $savedQuantities);
@endphp
@section('title', $isReadOnly ? 'Consultar registro diario' : 'Editar registro diario')
@section('content')
@include('period._form_styles')
<div class="period-workspace my-4">
 @if ($errors->any())<div class="alert alert-danger">Revise los campos marcados e inténtelo nuevamente.</div>@endif
 @if ($isReadOnly)
  <div class="alert alert-warning" role="status">Este período está {{ $isCanceled ? 'anulado' : 'vencido' }} y es de solo lectura.</div>
 @endif
 <form id="period-form" action="{{ route('period.update', $period) }}" method="POST">@csrf @method('PUT')
  <fieldset class="period-editor-grid" @if ($isReadOnly) disabled @endif>
   <section class="period-editor-card period-editor-details" aria-labelledby="period-details-title">
    <h2 id="period-details-title" class="period-editor-heading"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Datos del período</h2>
   <div class="mb-3"><label class="form-label">Programa</label><select class="form-select" name="idprogram" id="idprogram" required>@foreach($programs as $row)<option value="{{ $row->id }}" data-unitprice="{{ $row->oneprice }}" data-fiveprice="{{ $row->fiveprice }}" data-tenprice="{{ $row->tenprice }}" data-twentyprice="{{ $row->twentyprice }}" data-thirtyprice="{{ $row->thirtyprice }}" {{ (int)old('idprogram',$period->id_programprice)===(int)$row->id?'selected':'' }}>{{ $row->programname }} / {{ $row->textcategoryprice }}</option>@endforeach</select></div>
   <div class="mb-3"><label class="form-label">Cliente</label><input class="form-control" value="{{ $customer->name }} — {{ $customer->document_number }}" disabled><div class="form-text">El cliente no cambia al editar un registro.</div></div>
   <div id="customer-history" class="alert alert-light border small"></div>
   <div class="mb-3"><label class="form-label">Fecha de inicio</label><input type="text" name="startdate" id="inputdatestart" class="form-control" value="{{ old('startdate', Carbon\Carbon::parse($period->start_date)->format('d-m-Y')) }}" readonly></div>
   <input type="hidden" name="numberofdays" id="numberofdays" value="{{ old('numberofdays', $perioddays->count()) }}">
   </section>
   <section class="period-editor-card period-editor-billing" aria-label="Facturación">
   <div id="billing"><div class="billing-card"><h2 class="period-editor-heading"><i class="bi bi-cash-coin"></i> Facturación</h2><label for="valquantitymenu" class="form-label">Cantidad total de menús</label><input type="number" id="valquantitymenu" class="form-control mb-2" min="1" max="364635" step="1" aria-describedby="menu-total-help"><div id="menu-total-help" class="form-text mb-2">Al cambiar el total se ajustan las últimas fechas programadas.</div><label class="form-label">Precio unitario (S/)</label><input type="number" step="0.01" min="0" name="valunitprice" id="valunitprice" class="form-control mb-2" value="{{ old('valunitprice', $period->unitprice_moment) }}" required><label class="form-label">Precio total (S/)</label><input type="number" step="0.01" min="0" name="valtotalprice" id="valtotalprice" class="form-control" value="{{ old('valtotalprice', $period->total_price) }}" required><div class="form-text mt-2"><i class="bi bi-info-circle"></i> Los importes pueden ajustarse manualmente.</div></div></div>
   </section>
   <div class="period-editor-schedule"><div class="period-form-panel"><div class="period-form-panel__header"><i class="bi bi-calendar2-week"></i><h5>Programación diaria</h5></div><div class="period-form-panel__body"><div class="table-responsive"><table class="table table-sm align-middle period-schedule-table period-schedule-table--edit"><thead><tr><th>Día</th><th>Fecha</th><th class="text-end">Menús</th></tr></thead><tbody id="tbodylistdays">@foreach($scheduledDates as $index => $date)<tr><td class="day-name">{{ $isReadOnly ? $perioddays[$index]->dayname : "" }}</td><td><input type="hidden" name="listdate[]" class="day-date" value="{{ $date }}"><time class="schedule-date"></time></td><td><div class="schedule-stepper"><button type="button" class="menu-step" data-step="-1" aria-label="Quitar un menú">−</button><input type="number" name="listcantidad[]" class="day-qty" aria-label="Menús del día" min="0" max="999" value="{{ $scheduledQuantities[$index] ?? 0 }}" readonly><button type="button" class="btn btn-outline-secondary menu-step" data-step="1" aria-label="Agregar un menú">+</button></div></td></tr>@endforeach</tbody><tfoot class="schedule-totals"><tr><th scope="row">Totales</th><td><span id="schedule-date-count">0</span> fechas</td><td class="text-end"><span id="schedule-menu-count">0</span> menús</td></tr></tfoot></table></div><div class="form-text"><i class="bi bi-pencil-square"></i> Cambie la cantidad por día. Las fechas se ajustan automáticamente para conservar el total de menús.</div></div></div></div>
  </fieldset>
  <div class="period-editor-actions">
   <a href="{{ route('period.index') }}" class="btn btn-outline-secondary">{{ $isReadOnly ? 'Ir al Diario' : 'Cancelar' }}</a>
   @unless ($isReadOnly)
    <button class="btn btn-success" type="submit">Guardar cambios</button>
   @endunless
   @unless ($isCanceled)
    <button class="btn btn-outline-danger" type="submit" form="cancel-period-form" onclick="return confirm('¿Anular este período?')">Anular</button>
   @endunless
  </div>
 </form>
 @if ($period->status !== 'Anulado')
  <form id="cancel-period-form" action="{{ route('period.cancel', $period) }}" method="POST" class="d-none">
   @csrf
   @method('PATCH')
  </form>
 @endif
</div>
@endsection
@section('customscripts')
<script>
$(function(){
 function updateScheduleTotals(menuCount) {
     $('#schedule-date-count').text($('#tbodylistdays .day-date').length);
     $('#schedule-menu-count').text(menuCount);
 }

 const schedule = $('#tbodylistdays');
 const menuTotal = $('#valquantitymenu');
 const holidays = new Set(@json($holidays->values()));
 const today = @json(Carbon\Carbon::today()->toDateString());

 function total() {
     return schedule.find('.day-qty').get().reduce((sum, input) => sum + Number(input.value || 0), 0);
 }

 function syncSchedule() {
     const menus = total();
     menuTotal.val(menus);
     updateScheduleTotals(menus);
     $('#numberofdays').val(schedule.children('tr').length);
     const firstDate = schedule.find('.day-date').get().map(input => input.value).filter(Boolean).sort()[0];
     if (firstDate) $('#inputdatestart').val(moment(firstDate).format('DD-MM-YYYY'));
 }

 schedule.find('.day-date').each(function () {
     const row = $(this).closest('tr');
     const date = moment(row.find('.day-date').val(), 'YYYY-MM-DD', true);
     if (date.isValid()) {
         row.find('.day-name').text(date.locale('es').format('dddd'));
         row.find('.schedule-date').attr('datetime', this.value).text(date.format('DD/MM/YYYY'));
     }
 });

 schedule.on('click', '.menu-step', function () {
     const input = $(this).closest('.schedule-stepper').find('.day-qty');
     const next = Number(input.val()) + Number(this.dataset.step);
     if (next < Number(input.attr('min')) || next > Number(input.attr('max'))) return;
     input.data('previousQuantity', input.val()).val(next).trigger('change');
 });

 schedule.on('focusin', '.day-qty', function () {
     $(this).data('previousQuantity', this.value);
 });

 schedule.on('change', '.day-qty', function () {
     const previousQuantity = $(this).data('previousQuantity') ?? this.defaultValue;
     if (this.value === '' || !this.checkValidity()
         || menuTotal.triggerHandler('change', [$(this).closest('tr')[0]]) === false) {
         this.value = previousQuantity;
         syncSchedule();
     }
     $(this).data('previousQuantity', this.value);
 });

 menuTotal.on('change', function (event, editedRow) {
     const target = Number(this.value);
     const difference = target - total();
     const rows = schedule.children('tr').get()
         .sort((a, b) => $(b).find('.day-date').val().localeCompare($(a).find('.day-date').val()));
     const futureRows = rows.filter(row => row !== editedRow && $(row).find('.day-date').val() >= today);
     const adjustable = futureRows.reduce((sum, row) => sum + Number($(row).find('.day-qty').val()), 0);

     if (!Number.isInteger(target) || target < 1 || difference < -adjustable || rows.length + Math.max(0, difference) > 365) {
         window.alert('Ingrese un total válido. Se conservan las fechas pasadas y el máximo es de 365 fechas.');
         syncSchedule();
         return false;
     }

     if (difference > 0) {
         const lastDate = rows.length ? $(rows[0]).find('.day-date').val() : '';
         const lastScheduledDate = moment(lastDate, 'YYYY-MM-DD', true);
         const date = lastScheduledDate.isValid() && lastDate >= today
             ? lastScheduledDate
             : moment(today, 'YYYY-MM-DD', true);
         for (let added = 0; added < difference;) {
             date.add(1, 'day');
             const isoDate = date.format('YYYY-MM-DD');
             if (date.isoWeekday() > 5 || holidays.has(isoDate)) continue;
             const row = $('<tr><td class="day-name"></td><td><input type="hidden" name="listdate[]" class="day-date"><time class="schedule-date"></time></td><td><div class="schedule-stepper"><button type="button" class="menu-step" data-step="-1" aria-label="Quitar un menú">−</button><input type="number" name="listcantidad[]" class="day-qty" aria-label="Menús del día" min="0" max="999" readonly><button type="button" class="btn btn-outline-secondary menu-step" data-step="1" aria-label="Agregar un menú">+</button></div></td></tr>');
             row.find('.day-name').text(date.locale('es').format('dddd'));
             row.find('.day-date').val(isoDate);
             row.find('.schedule-date').attr('datetime', isoDate).text(date.format('DD/MM/YYYY'));
             row.find('.day-qty').val(1);
             schedule.append(row);
             added++;
         }
     } else if (difference < 0) {
         let remaining = -difference;
         for (const row of futureRows) {
             if (!remaining) break;
             const quantityInput = $(row).find('.day-qty');
             const quantity = Number(quantityInput.val());
             if (quantity <= remaining) {
                 row.remove();
                 remaining -= quantity;
             } else {
                 quantityInput.val(quantity - remaining);
                 break;
             }
         }
     }
     syncSchedule();
 });

 syncSchedule();
 $('#period-form').on('submit', function () {
     if (Number(menuTotal.val()) !== total()) return menuTotal.triggerHandler('change');
 });
 $('#valunitprice').on('input',function(){$('#valtotalprice').val((Number(this.value||0)*total()).toFixed(2))});
 $.get('{{ route('period.customer-history',$customer) }}').done(rows=>$('#customer-history').html('<strong>Historial del cliente</strong><ul class="mb-0">'+rows.map(r=>`<li>${r.programname} / ${r.textcategoryprice}: ${moment(r.start_date).format('DD-MM-YYYY')} a ${moment(r.end_date).format('DD-MM-YYYY')} (${r.status})</li>`).join('')+'</ul>'));
});
</script>
@endsection
