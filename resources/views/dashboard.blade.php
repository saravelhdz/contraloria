 <x-app-layout>
     <x-slot name="header">
         Hola {{ Auth::user()->name }} -
         {{ config('departamentos.departments')[Auth::user()->department_code] ?? 'Departamento no asignado' }}
     </x-slot>

     <div class="row">
         @if (Auth::user()->department_code == 'CM')
             @include('partials.dashboadCapacitacion')
         @elseif (Auth::user()->department_code == 'AC')
             @include('partials.dashboadAtencionC')
         @elseif (Auth::user()->department_code == 'SPS')
             @include('partials.dashboadSeguimientoP')
         @elseif (Auth::user()->department_code == 'UIE' or Auth::user()->department_code == 'DCS')
             @include('partials.dashboadDirector')
         @endif
     </div>
 </x-app-layout>
