@extends('layouts.maintemplate')
@section('title', 'Crear registro diario')
@section('content')
@include('period._form_styles')
<div class="period-workspace my-4">
 @if ($errors->any())<div class="alert alert-danger">Revise los campos marcados e inténtelo nuevamente.</div>@endif
 <div id="period-conflict-alert" class="alert alert-warning d-none"></div>
 <form id="period-form" action="{{ route('period.store') }}" method="POST">@csrf
  <div class="period-editor-grid">
   <section class="period-editor-card period-editor-details" aria-labelledby="period-details-title">
    <h2 id="period-details-title" class="period-editor-heading"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Datos del período</h2>
   <div class="mb-3"><label class="form-label">Programa <span class="text-danger">*</span></label>
    @if ($selectedProgramPriceId)<input type="hidden" name="idprogram" value="{{ $selectedProgramPriceId }}">@endif
    <select class="form-select @error('idprogram') is-invalid @enderror" name="{{ $selectedProgramPriceId ? '' : 'idprogram' }}" id="idprogram" {{ $selectedProgramPriceId ? 'disabled' : 'required' }}><option disabled value="" {{ old('idprogram', $selectedProgramPriceId) ? '' : 'selected' }}>Seleccione...</option>@foreach ($programs as $row)<option value="{{ $row->id }}" data-unitprice="{{ $row->oneprice }}" data-fiveprice="{{ $row->fiveprice }}" data-tenprice="{{ $row->tenprice }}" data-twentyprice="{{ $row->twentyprice }}" data-thirtyprice="{{ $row->thirtyprice }}" {{ (int) old('idprogram', $selectedProgramPriceId) === (int) $row->id ? 'selected' : '' }}>{{ $row->programname }} / {{ $row->textcategoryprice }}</option>@endforeach</select>
    @if ($selectedProgramPriceId)<div class="form-text"><i class="bi bi-lock-fill"></i> Programa de la renovación.</div>@endif @error('idprogram')<div class="invalid-feedback">{{ $message }}</div>@enderror
   </div>
   <div class="mb-3"><label class="form-label">Cliente <span class="text-danger">*</span></label><div class="input-group">
    @if ($selectedCustomerId)<input type="hidden" name="idcustomer" value="{{ $selectedCustomerId }}">@endif
    <select class="form-select @error('idcustomer') is-invalid @enderror" id="idcustomer" name="{{ $selectedCustomerId ? '' : 'idcustomer' }}" {{ $selectedCustomerId ? 'disabled' : 'required' }}><option disabled value="" {{ old('idcustomer', $selectedCustomerId) ? '' : 'selected' }}>Seleccione...</option>@foreach ($customers as $row)<option value="{{ $row->id }}" {{ (int) old('idcustomer', $selectedCustomerId) === (int) $row->id ? 'selected' : '' }}>{{ $row->name }} — {{ $row->document_number }}</option>@endforeach</select>
    @if ($selectedCustomerId)<span class="input-group-text" title="Cliente fijado"><i class="bi bi-lock-fill"></i></span>@else<a class="btn btn-primary" href="{{ route('customer.create') }}" aria-label="Crear cliente"><i class="bi bi-person-plus"></i></a>@endif
   </div>@error('idcustomer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
   <div id="customer-history" class="alert alert-light border small d-none"></div>
   <div class="mb-3"><label class="form-label">Fecha de inicio <span class="text-danger">*</span></label><input type="text" name="startdate" id="inputdatestart" class="form-control @error('startdate') is-invalid @enderror" placeholder="dd-mm-aaaa" value="{{ old('startdate') }}" autocomplete="off" required>@error('startdate')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
   <div class="mb-3"><fieldset class="period-plan-fieldset"><legend class="form-label">Plan contratado</legend><div class="period-plan-options">@foreach ([5 => '5 días', 11 => '10 + 1 días', 22 => '20 + 2 días', 35 => '30 + 5 días'] as $value => $label)<div class="period-plan-option"><input class="form-check-input plan-days" type="radio" name="numberofdays" id="days{{ $value }}" value="{{ $value }}" {{ (int) old('numberofdays') === $value ? 'checked' : '' }} required><label class="form-check-label" for="days{{ $value }}">{{ $label }}</label></div>@endforeach</div></fieldset> @error('numberofdays')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
   </section>
   <section class="period-editor-card period-editor-billing" aria-label="Facturación">
   <div id="billing"><div class="billing-card"><h2 class="period-editor-heading"><i class="bi bi-cash-coin"></i> Facturación</h2><label class="form-label">Cantidad total de menús</label><input id="valquantitymenu" class="form-control mb-2" value="0" readonly><label class="form-label">Precio unitario (S/)</label><input type="number" step="0.01" min="0" name="valunitprice" id="valunitprice" class="form-control mb-2" value="{{ old('valunitprice', '0.00') }}" required><label class="form-label">Precio total (S/)</label><input type="number" step="0.01" min="0" name="valtotalprice" id="valtotalprice" class="form-control" value="{{ old('valtotalprice', '0.00') }}" required><div class="form-text mt-2"><i class="bi bi-info-circle"></i> Los importes se calculan como referencia y pueden ajustarse manualmente.</div></div></div>
   </section>
   <div class="period-editor-schedule"><div class="period-form-panel"><div class="period-form-panel__header"><i class="bi bi-calendar2-week"></i><h5>Programación diaria</h5></div><div class="period-form-panel__body"><div class="table-responsive"><table class="table table-sm align-middle period-schedule-table period-schedule-table--edit"><thead><tr><th>Día</th><th>Fecha</th><th class="text-end">Menús</th></tr></thead><tbody id="tbodylistdays"><tr><td colspan="3" class="text-center text-muted py-4">Elige la fecha de inicio y el plan para generar las entregas.</td></tr></tbody><tfoot class="schedule-totals"><tr><th scope="row">Totales</th><td><span id="schedule-date-count">0</span> fechas</td><td class="text-end"><span id="schedule-menu-count">0</span> menús</td></tr></tfoot></table></div><div class="form-text"><i class="bi bi-pencil-square"></i> Ajusta los menús de cada día con los botones − y +.</div></div></div></div>
  </div>
  <div class="period-editor-actions"><a class="btn btn-outline-secondary" href="{{ route('period.index') }}">Cancelar</a> <button type="submit" class="btn btn-success" id="period-submit">Crear período</button></div>
 </form>
</div>
@endsection
@section('customscripts')
<script>
$(function(){
 function updateScheduleTotals(menuCount) {
     $('#schedule-date-count').text($('#tbodylistdays .day-date').length);
     $('#schedule-menu-count').text(menuCount);
 }

 const holidays=@json($holidays); let manual=false;
 $('#inputdatestart').datepicker({format:'dd-mm-yyyy',autoclose:true,startDate:new Date(),language:'es',daysOfWeekDisabled:[0,6],datesDisabled:holidays.map(d=>moment(d).format('DD-MM-YYYY'))}).on('change',generate);
 $('.plan-days').on('change',generate); $('#idprogram').on('change',function(){manual=false;billing();conflict()}); $('#idcustomer').on('change',function(){history();conflict()});
 $('#valunitprice').on('input',function(){manual=true;$('#valtotalprice').val((Number(this.value||0)*total()).toFixed(2))}); $('#valtotalprice').on('input',()=>manual=true);
 $('#tbodylistdays').on('click', '.menu-step', function () {
     const input = $(this).closest('.schedule-stepper').find('.day-qty');
     const step = Number(this.dataset.step);
     const next = Number(input.val()) + step;
     if (next < Number(input.attr('min')) || next > Number(input.attr('max'))) return;
     const schedule = $('#tbodylistdays');
     if (step < 0) {
         if (schedule.children('tr').length >= 365) return;
         const nextDate = moment(schedule.find('.day-date').last().val(), 'YYYY-MM-DD', true);
         do {
             nextDate.add(1, 'day');
         } while (nextDate.isoWeekday() > 5 || holidays.includes(nextDate.format('YYYY-MM-DD')));
         schedule.append(scheduleRow(nextDate));
     } else {
         const lastAvailable = schedule.find('.day-qty').filter(function () {
             return this !== input[0] && Number(this.value) > 0;
         }).last();
         if (!lastAvailable.length) return;
         const remaining = Number(lastAvailable.val()) - 1;
         if (remaining === 0) lastAvailable.closest('tr').remove();
         else lastAvailable.val(remaining);
     }
     input.val(next);
     billing();
     conflict();
 });
 function scheduleRow(d) {
     const iso = d.format('YYYY-MM-DD');
     return `<tr><td class="day-name">${d.locale('es').format('dddd')}</td><td><input type="hidden" name="listdate[]" class="day-date" value="${iso}"><time class="schedule-date" datetime="${iso}">${d.format("DD/MM/YYYY")}</time></td><td><div class="schedule-stepper"><button type="button" class="menu-step" data-step="-1" aria-label="Quitar un menú">−</button><input type="number" name="listcantidad[]" class="day-qty" aria-label="Menús del día" min="0" max="999" value="1" readonly><button type="button" class="menu-step" data-step="1" aria-label="Agregar un menú">+</button></div></td></tr>`;
 }
 function generate(){const n=Number($('.plan-days:checked').val()),start=moment($('#inputdatestart').val(),'DD-MM-YYYY',true);if(!n||!start.isValid())return;let html='',made=0,d=start.clone();while(made<n){const iso=d.format('YYYY-MM-DD');if(d.isoWeekday()<6&&!holidays.includes(iso)){html+=scheduleRow(d);made++}d.add(1,'day')}$('#tbodylistdays').html(html);manual=false;billing();conflict()}
 function total(){let n=0;$('.day-qty').each(function(){n+=Number(this.value||0)});$('#valquantitymenu').val(n); updateScheduleTotals(n);return n}
 function billing(){const q=total(),days=Number($('.plan-days:checked').val()),o=$('#idprogram option:selected');if(!o.val()||manual)return;let u=Number(o.data('unitprice')||0);if(days===35)u=Number(o.data('thirtyprice')||0)/35;else if(days===22)u=Number(o.data('twentyprice')||0)/22;else if(days===11)u=Number(o.data('tenprice')||0)/11;else if(days===5)u=Number(o.data('fiveprice')||0)/5;$('#valunitprice').val(u.toFixed(2));$('#valtotalprice').val((u*q).toFixed(2))}
 function ids(){return{customer:$('input[name=idcustomer]').val()||$('#idcustomer').val(),program:$('input[name=idprogram]').val()||$('#idprogram').val()}}
 let conflictRequest;
 function conflict() {
     if (conflictRequest) conflictRequest.abort();
     const x = ids(), dates = $('#tbodylistdays .day-date');
     const start = dates.first().val(), end = dates.last().val();
     if (!x.customer || !x.program || !start || !end) return;
     conflictRequest = $.get('{{ route('period.check-conflict') }}', {
         idcustomer: x.customer, idprogram: x.program,
         startdate: moment(start).format('DD-MM-YYYY'), numberofdays: dates.length, enddate: end
     }).done(data => {
         $('#period-conflict-alert').toggleClass('d-none', !data.conflict).text(data.message || '');
         $('#period-submit').prop('disabled', data.conflict);
     });
 }
 function history(){const id=ids().customer;if(!id)return;$.get(`{{ url('customer') }}/${id}/period-history`).done(rows=>{$('#customer-history').html(rows.length?'<strong>Historial del cliente</strong><ul class="mb-0">'+rows.map(r=>`<li>${r.programname} / ${r.textcategoryprice}: ${moment(r.start_date).format('DD-MM-YYYY')} a ${moment(r.end_date).format('DD-MM-YYYY')} (${r.status})</li>`).join('')+'</ul>':'<strong>Historial:</strong> Sin períodos anteriores.').removeClass('d-none')})}
 if($('.plan-days:checked').length&&$('#inputdatestart').val())generate();history();
});
</script>
@endsection
