<div>
<div class="">
<div class="container pt-3 d-flex justify-content-center mb-3">
  <div class="border rounded shadow p-3 col-md-6">
     <div class="rounded float-end pb-3">
         <img src="{{asset('img/LOGO_RANSA_2.png')}}" width="200" alt="{{'Imagen del logo'}}">
      </div>
  <div class="border-bottom shadow-sm pb-4 pt-2 text-white" style="background:#009A3F">
    <div class="pt-5 px-5">
      <h1><P>CHECKLIST DE INSPECCION DE TRANSPORTES</P></h1>
    </div>
  </div>

  {{-- Generalidades --}}
  @if ($currentStep == 1)
  <div class="step-one">
  <div class="form-control">
    <div class="card-header bg-secondary text-white">
      1/8 - Generalidades
      <br>
    </div>
    {{-- <div class="mb-3 mt-3">
        <label for="fecha" class="form-label">Fecha*</label>

        <audio id="myAudio" controls hidden>
        <source src="" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click=""><i class="fa-solid fa-volume-high"></i></button>

        <input type="date" class="form-control @error('fecha') is-invalid @enderror " id="fecha" wire:model.defer="fecha">
        @error('fecha')
        <small id="fechahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div> --}}


      <div class="mb-3">
        <label for="tipoflota" class="form-label">Tipo de Flota*</label>

        <audio id="myAudio" controls hidden>
        <source src="{{ asset('audios/tipo flota.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playAudio"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('tipoflota') is-invalid @enderror" id="tipoflota" wire:model="tipoflota" :value="tipoflota">
          <option>-- seleccionar --</option>
           <option value="Flota Ransa">Flota Ransa</option>
           <option value="Flota Tercera">Flota Tercera</option>
        </select>
        @error('tipoflota')
        <small id="tipoflotahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>

      <div class="mb-3">
        <label for="tipocheck" class="form-label">Tipo de Check*</label>

        <audio id="myAudiochecks" controls hidden>
        <source src="{{ asset('audios/tipo de checks.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playchecks"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('tipocheck') is-invalid @enderror" id="tipocheck" wire:model.defer="tipocheck" :value="tipocheck">
          <option>-- seleccionar --</option>
          <option value="Diario">Diario (opción para conductores)</option>
          <option value="Aleatorios">Aleatorios (Opción para supervisores)</option>
        </select>
        @error('tipocheck')
        <small id="tipocheckhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>


      <div class="mb-3">
        <label for="CentroDistribucion" class="form-label">Centro de distribución*</label>

        <audio id="myAudioCD" controls hidden>
        <source src="{{ asset('audios/CD.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playCD"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('CentroDistribucion') is-invalid @enderror" id="CentroDistribucion" wire:model="CentroDistribucion">
          <option>-- seleccionar --</option>
           @foreach ( $Cd as $cds)
              <option value="{{$cds->id}}">{{$cds->name}}</option>
          @endforeach
        </select>
        @error('CentroDistribucion')
        <small id="CentroDistribucionhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>

      <div class="mb-3">
        <label for="Nombre" class="form-label">Nombre del Conductor*</label>

        <audio id="myAudioConductor" controls hidden>
        <source src="{{ asset('audios/CONDUCTOR.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playConductor"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('Nombre') is-invalid @enderror " id="Nombre" wire:model="Nombre">
            <option>--Seleccionar--</option>
            @if(!is_null($filtorporcd))
            @foreach ($filtorporcd as $filtorporcds )
            <option value="{{$filtorporcds->id}}">{{$filtorporcds->name}} {{$filtorporcds->lastname}}</option>
            @endforeach
            @endif
        </select>
        @error('Nombre')
        <small id="NombrehelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>

      <div class="mb-3">
        <label for="placa" class="form-label">Placa del vehículo*</label>

        <audio id="myAudioPlaca" controls hidden>
        <source src="{{ asset('audios/PLACA VEHICULO.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playPlaca"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('placa') is-invalid @enderror " id="placa" wire:model.defer="placa">
            <option>--Seleccionar--</option>
            @if (!is_null($placasxcd))
                @foreach ($placasxcd as $placa )
                 <option value="{{$placa->id}}">{{ $placa->name }}</option>
                @endforeach
            @endif
        </select>
        @error('placa')
        <small id="placahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>

      <div class="mb-3">
        <label for="km" class="form-label">Km de salida*</label>

        <audio id="myAudioKm" controls hidden>
        <source src="{{ asset('audios/km.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playKm"><i class="fa-solid fa-volume-high"></i></button>

        <input type="number" class="form-control @error('km') is-invalid @enderror" id="km" wire:model.defer="km" placeholder="Solo se puede ingresar numero">
        @error('km')
        <small id="kmhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
      @enderror
      </div>

      <div class="mb-3">
        <label for="EstadoParabrisa" class="form-label">Estado del parabrisas*</label>

        <audio id="myAudioParabrisa" controls hidden>
        <source src="{{ asset('audios/Parabrisas.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playParabrisa"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('EstadoParabrisa') is-invalid @enderror" id="EstadoParabrisa" wire:model.defer="EstadoParabrisa">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('EstadoParabrisa')
        <small id="EstadoParabrisahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
      @enderror
      </div>

      <div class="mb-3">
        <label for="puntociego" class="form-label">Estado del retrovisor y punto ciego*</label>

        <audio id="myAudioRetrovisores" controls hidden>
        <source src="{{ asset('audios/retrovosores.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playRetrovisor"><i class="fa-solid fa-volume-high"></i></button>

       <table class="table table-striped">
         <tr>
            <th>Retrovisor derecho</th>
            <td>
                <select class="form-select @error('retrovisorderecho') is-invalid @enderror" name="retrovisorderecho" wire:model.defer="retrovisorderecho" id="retrovisorderecho">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                <option value="No tiene">No tiene</option>
                </select>
                @error('retrovisorderecho')
                 <small id="retrovisorderechohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
                  @enderror
            </td>
         </tr>

         <tr>
            <th>Retrovisor izquierdo</th>
            <td>
                <select class="form-select @error('retrovisorizquierdo') is-invalid @enderror" name="retrovisorizquierdo" wire:model.defer="retrovisorizquierdo" id="retrovisorizquierdo">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                <option value="No tiene">No tiene</option>
                </select>
                @error('retrovisorizquierdo')
                <small id="retrovisorizquierdohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
                @enderror
            </td>
         </tr>

         <tr>
            <th>Punto ciego derecho</th>
            <td>
                <select class="form-select @error('puntociegod') is-invalid @enderror" name="puntociegod" wire:model.defer="puntociegod" id="puntociegod">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                <option value="No tiene">No tiene</option>
                </select>
                @error('puntociegod')
                 <small id="puntociegodhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
                  @enderror
            </td>
         </tr>

         <tr>
            <th>Punto ciego izquierdo</th>
            <td>
                <select class="form-select @error('puntociegoi') is-invalid @enderror" name="puntociegoi" wire:model.defer="puntociegoi" id="puntociegoi">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                <option value="No tiene">No tiene</option>
                </select>
                @error('puntociegoi')
                <small id="puntociegoihelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
                 @enderror
            </td>
         </tr>

       </table>
      </div>

      <div class="mb-3">
        <label for="estadofuncionalidad" class="form-label @error('estadofuncionalidad') is-invalid @enderror">Estado y funcionalidad de limpiaparabrisas*</label>

        <audio id="myAudioLimpiaparabrisa" controls hidden>
        <source src="{{ asset('audios/LIMPIAPARABRISA.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLimpiaparabrisa"><i class="fa-solid fa-volume-high"></i></button>

          <table>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" wire:model.defer="estadofuncionalidad" value="Buen estado: Cumple con sus funciones al 100 sin presentar algun tipo de desperfecto">
          <label class="form-check-label" for="exampleRadios1">
            Buen estado: Cumple con sus funciones al 100 sin presentar algún tipo de desperfecto.
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios2" wire:model.defer="estadofuncionalidad" value="Estado Regular: Cumple sus funciones, sin embargo tiene algun tipo de desperfecto como lentitud etc">
          <label class="form-check-label" for="exampleRadios2">
          Estado Regular: Cumple sus funciones, sin embargo tiene algún tipo de desperfecto como lentitud etc.
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios3" wire:model.defer="estadofuncionalidad" value="Mal estado: No cumple con su funcionalidad, requiere cambio urgente">
          <label class="form-check-label" for="exampleRadios3">
          Mal estado: No cumple con su funcionalidad, requiere cambio urgente.
          </label>
        </div>
          </table>
        @error('estadofuncionalidad')
        <small id="estadofuncionalidadhelpId" class="form-text invalid-feedback">{{ $message }}</small>
       @enderror
      </div>

      <div class="mb-3">
        <label for="cajafuerte" class="form-label @error('estadofuncionalidad') is-invalid @enderror">Estado de caja fuerte*</label>

        <audio id="myAudioCajaFuerte" controls hidden>
        <source src="{{ asset('audios/caja fuerte.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playCajaFuerte"><i class="fa-solid fa-volume-high"></i></button>

        <table>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" wire:model.defer="cajafuerte" value="En buenas condiciones">
          <label class="form-check-label" for="flexRadioDefault1">
          En buenas condiciones.
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" wire:model.defer="cajafuerte" value="Malas condiciones">
          <label class="form-check-label" for="flexRadioDefault2">
          Malas condiciones.
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3" wire:model.defer="cajafuerte" value="No tiene">
          <label class="form-check-label" for="flexRadioDefault3">
          No tiene.
          </label>
        </div>
          </table>
        @error('cajafuerte')
        <small id="cajafuertehelpId" class="form-text invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      </div>
      </div>
      @endif

      {{-- luces --}}
      @if ($currentStep == 2)
      <div class="step-two">
      <div class="form-control">
      <div class="card-header bg-secondary text-white">
      2/8 - Luces
      <br>
      </div>
      <div class="mb-3">
        <label for="lucesbaja" class="form-label">Luces Bajas y Altas*</label>

        <audio id="myAudioLucesBajas" controls hidden>
        <source src="{{ asset('audios/luces bajas.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLucesBajas"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('lucesbaja') is-invalid @enderror" id="lucesbaja" wire:model.defer="lucesbaja">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('lucesbaja')
        <small id="lucesbajahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="neblinero" class="form-label">Neblineros*</label>

        <audio id="myAudioNeblineros" controls hidden>
        <source src="{{ asset('audios/neblinero.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playNeblineros"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('neblinero') is-invalid @enderror" id="neblinero" wire:model.defer="neblinero">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No aplica">No aplica</option>
        </select>
        @error('neblinero')
        <small id="neblinerohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="lucesdireccionales" class="form-label">Estado de las luces Direccionales*</label>

        <audio id="myAudioLucesDirecciones" controls hidden>
        <source src="{{ asset('audios/lucesDirecciones.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLucesDirecciones"><i class="fa-solid fa-volume-high"></i></button>

        <table class="table table-striped">
            <tr>
                <th>
                    Direccional Derecha
                </th>
                <td>
                <select class="form-select @error('direccionalD') is-invalid @enderror" name="direccionalD" wire:model.defer="direccionalD" id="direccionalD">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                </select>
                @error('direccionalD')
                <small id="direccionalDhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
                @enderror
                </td>
            </tr>
            <tr>
                <th>
                    Direccional Izquierda
                </th>
                <td>
                <select class="form-select @error('direccionalI') is-invalid @enderror" name="direccionalI" wire:model.defer="direccionalI" id="direccionalI">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                </select>
                @error('direccionalI')
                <small id="direccionalIhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
                @enderror
                </td>
            </tr>
        </table>

      </div>
      <div class="mb-3">
        <label for="luceparqueo" class="form-label">Luces de parqueo*</label>

        <audio id="myAudioLucesParqueo" controls hidden>
        <source src="{{ asset('audios/LucesParqueo.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLucesParqueo"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('luceparqueo') is-invalid @enderror" id="luceparqueo" wire:model.defer="luceparqueo">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('luceparqueo')
        <small id="luceparqueohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="lucefreno" class="form-label">Luces de freno*</label>

        <audio id="myAudioLucesFreno" controls hidden>
        <source src="{{ asset('audios/LucesFreno.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLucesFreno"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('lucefreno') is-invalid @enderror" id="lucefreno" wire:model.defer="lucefreno">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('lucefreno')
        <small id="lucefrenohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="lucesreflectiva" class="form-label">Cinta o luces reflectivas*</label>

        <audio id="myAudioLucesReflectivos" controls hidden>
        <source src="{{ asset('audios/LucesReflectivas.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLucesReflectivos"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('lucesreflectiva') is-invalid @enderror" id="lucesreflectiva" wire:model.defer="lucesreflectiva">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No contiene">No contiene</option>
        </select>
        @error('lucesreflectiva')
        <small id="lucesreflectivahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="faros" class="form-label">Estado de faros*</label>

        <audio id="myAudioFaros" controls hidden>
        <source src="{{ asset('audios/Faros.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playFaros"><i class="fa-solid fa-volume-high"></i></button>

        <div class="mb-2">
          <img src="{{ asset('img/checklist_distribucion_image.jpeg')}}" class="img-thumbnail" width="300" alt="Imagen de distribucion">
        </div>
        <table class="table table-striped">
          <tr>
            <th>
                Faro derecho
            </th>
            <td>
            <select class="form-select @error('faroDerecho') is-invalid @enderror" name="faroDerecho" wire:model.defer="faroDerecho" id="faroDerecho">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                </select>
                @error('faroDerecho')
                <small id="faroDerechohelpId" class="form-text invalid-feedback">{{ $message }}</small>
                @enderror
            </td>
          </tr>
          <tr>
            <th>
                Faro izquierdo
            </th>
            <td>
            <select class="form-select @error('faroIzquierdo') is-invalid @enderror" wire:model.defer="faroIzquierdo" name="faroIzquierdo" id="faroIzquierdo">
                <option >--seleccionar--</option>
                <option value="Buen estado">Buen estado</option>
                <option value="Regular">Regular</option>
                <option value="Mal estado">Mal estado</option>
                </select>
                @error('faroIzquierdo')
                <small id="faroIzquierdohelpId" class="form-text invalid-feedback">{{ $message }}</small>
                @enderror
            </td>
          </tr>
        </table>
      </div>
      </div>
      </div>
      @endif

      {{-- Mecánica del automotor --}}
      @if ($currentStep == 3)
      <div class="step-three">
     <div class="form-control">
    <div class="card-header bg-secondary text-white">
      3/8 - Mecánica del automotor
      <br>
    </div>
    <div class="mb-3">
        <label for="frenos" class="form-label">Estado de frenos*</label>

        <audio id="myAudioFrenos" controls hidden>
        <source src="{{ asset('audios/Frenos.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playFrenos"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('frenos') is-invalid @enderror" id="frenos" wire:model.defer="frenos">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('frenos')
        <small id="frenoshelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="frenoemergencia" class="form-label">Freno de energencia*</label>

        <audio id="myAudioFrenosEmergencia" controls hidden>
        <source src="{{ asset('audios/FrenoEmergencia.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playFrenosEmergencia"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('frenoemergencia') is-invalid @enderror" id="frenoemergencia" wire:model.defer="frenoemergencia">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('frenoemergencia')
        <small id="frenoemergenciahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="frenoliquido" class="form-label">Nivel de liquido de freno*</label>

        <audio id="myAudioLiquidoFreno" controls hidden>
        <source src="{{ asset('audios/LiquidoFreno.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLiquidoFreno"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('frenoliquido') is-invalid @enderror" id="frenoliquido" wire:model.defer="frenoliquido">
            <option>--Seleccionar--</option>
            <option value="Maxima">Maxima</option>
            <option value="Mínima">Mínima (Requiere rellenar)</option>
        </select>
        @error('frenoliquido')
        <small id="frenoliquidohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="aceite" class="form-label">Nivel de aceite de Motor*</label>

        <audio id="myAudioAceiteMotor" controls hidden>
        <source src="{{ asset('audios/AceiteMotor.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playAceiteMotor"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('aceite') is-invalid @enderror" id="aceite" wire:model.defer="aceite">
            <option>--Seleccionar--</option>
            <option value="Nivel Maxima">Nivel Maxima</option>
            <option value="Nivel Mínima">Nivel Mínima (Requiere rellenar)</option>
        </select>
        @error('aceite')
        <small id="aceitehelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="refrigerante" class="form-label">Nivel de liquido refrigerante*</label>

        <audio id="myAudioLiquidoRefrigernate" controls hidden>
        <source src="{{ asset('audios/LiquidoRefrigerante.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLiquidoRefrigernate"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('refrigerante') is-invalid @enderror" id="refrigerante" wire:model.defer="refrigerante">
            <option>--Seleccionar--</option>
            <option value="Nivel Maxima">Nivel Maxima</option>
            <option value="Nivel Mínima">Nivel Mínima (Requiere rellenar)</option>
        </select>
        @error('refrigerante')
        <small id="refrigerantehelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="balloneta" class="form-label">Estado de la balloneta*</label>

        <audio id="myAudioBalloneta" controls hidden>
        <source src="{{ asset('audios/Balloneta.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playBalloneta"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('balloneta') is-invalid @enderror" id="balloneta" wire:model.defer="balloneta">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No tiene">No tiene</option>
        </select>
        @error('balloneta')
        <small id="ballonetahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
    </div>
      </div>
     @endif

     {{-- Sonido de alerta --}}
     @if ($currentStep == 4)
      <div class="step-four">
     <div class="form-control">
    <div class="card-header bg-secondary text-white">
      4/8 - Sonido de alerta
      <br>
    </div>
    <div class="mb-3">
        <label for="bocina" class="form-label">Estado de Bocina*</label>

        <audio id="myAudioBocina" controls hidden>
        <source src="{{ asset('audios/Bocina.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playBocina"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('bocina') is-invalid @enderror" id="bocina" wire:model.defer="bocina">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
        </select>
        @error('bocina')
        <small id="bocinahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="alarmareto" class="form-label">Alarma de retro*</label>

        <audio id="myAudioRetro" controls hidden>
        <source src="{{ asset('audios/AlarmaRetro.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playRetro"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('alarmareto') is-invalid @enderror" id="alarmareto" wire:model.defer="alarmareto">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No contiene">No contiene</option>
        </select>
        @error('alarmareto')
        <small id="alarmaretohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
     </div>
      </div>
      @endif

    {{-- Herramientas y accesorios --}}
    @if ($currentStep == 5)
      <div class="step-five">
     <div class="form-control">
    <div class="card-header bg-secondary text-white">
      5/8 - Herramientas y accesorios
      <br>
    </div>
    <div class="mb-3">
        <label for="llanta" class="form-label">Llanta de emergencia*</label>

        <audio id="myAudioLlantaEmergencia" controls hidden>
        <source src="{{ asset('audios/llantaEmergente.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLlantaEmergencia"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('llanta') is-invalid @enderror" id="llanta" wire:model.defer="llanta">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No contiene">No contiene</option>
        </select>
        @error('llanta')
        <small id="llantahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="gata" class="form-label">Elevador Hidráulico (Gata)*</label>

        <audio id="myAudioHidraulica" controls hidden>
        <source src="{{ asset('audios/hidraulicaGata.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playHidraulica"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('gata') is-invalid @enderror" id="gata" wire:model.defer="gata">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No apta para el tipo de camión">No apta para el tipo de camión</option>
        </select>
        @error('gata')
        <small id="gatahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="cinturonseguridad" class="form-label">Cinturón de Seguridad*</label>

        <audio id="myAudioCinturonSeguridad" controls hidden>
        <source src="{{ asset('audios/CinturonSeguridad.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playCinturonSeguridad"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('cinturonseguridad') is-invalid @enderror" id="cinturonseguridad" wire:model.defer="cinturonseguridad">
            <option>--Seleccionar--</option>
            <option value="Buen estado en colores brillante (reflectivo)">Buen estado en colores brillante (reflectivo)</option>
            <option value="Mal estado colores brillante desgastado (reflectivo)">Mal estado colores brillante desgastado (reflectivo)</option>
        </select>
        @error('cinturonseguridad')
        <small id="cinturonseguridadhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="extintor" class="form-label">Estado del Extintor*</label>

        <audio id="myAudioExtintor" controls hidden>
        <source src="{{ asset('audios/extintores.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playExtintor"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('extintor') is-invalid @enderror" id="extintor" wire:model.defer="extintor">
            <option>--Seleccionar--</option>
            <option value="Extintor en buen estado con fecha de caducidad larga">Extintor en buen estado con fecha de caducidad larga</option>
            <option value="Extintor en buen estado con fecha de caducidad corta ">Extintor en buen estado con fecha de caducidad corta </option>
            <option value="Extintor caducado.">Extintor caducado.</option>
        </select>
        @error('extintor')
        <small id="extintorhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="velocimetro" class="form-label">Estado del Velocímetro*</label>

        <audio id="myAudioVelocimetro" controls hidden>
        <source src="{{ asset('audios/Velocimetro.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playVelocimetro"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('velocimetro') is-invalid @enderror" id="velocimetro" wire:model.defer="velocimetro">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No funciona">No funciona</option>
        </select>
        @error('velocimetro')
        <small id="velocimetrohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="triangulotranca" class="form-label">Estado de triángulos y Tranca (traba llantas)*</label>

        <audio id="myAudioTriangulo" controls hidden>
        <source src="{{ asset('audios/TrianguloyTranca.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playTriangulo"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('triangulotranca') is-invalid @enderror" id="triangulotranca" wire:model.defer="triangulotranca">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No tiene triangulo">No tiene triangulo </option>
            <option value="No tiene tranca (Traba llantas)">No tiene tranca (Traba llantas) </option>
            <option value="No tiene triangulo ni tranca (Traballantas)">No tiene triangulo ni tranca (Traballantas) </option>
        </select>
        @error('triangulotranca')
        <small id="triangulotrancahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="conoseguridad" class="form-label">Estado de Conos de seguridad*</label>

        <audio id="myAudioCono" controls hidden>
        <source src="{{ asset('audios/ConoSeguridad.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playCono"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('conoseguridad') is-invalid @enderror" id="conoseguridad" wire:model.defer="conoseguridad">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No tiene cono">No tiene cono </option>
        </select>
        @error('conoseguridad')
        <small id="conoseguridadhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="linterna" class="form-label">Linterna de Emergencia*</label>

        <audio id="myAudioLinterna" controls hidden>
        <source src="{{ asset('audios/LinternaEmergencia.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLinterna"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('linterna') is-invalid @enderror" id="linterna" wire:model.defer="linterna">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No tiene">No tiene </option>
        </select>
        @error('linterna')
        <small id="linternahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3">
        <label for="martilloseguridad" class="form-label">Martillo de seguridad.*</label>

        <audio id="myAudioMartillo" controls hidden>
        <source src="{{ asset('audios/MartilloSeguridad.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playMartillo"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('martilloseguridad') is-invalid @enderror" id="martilloseguridad" wire:model.defer="martilloseguridad">
            <option>--Seleccionar--</option>
            <option value="Buen estado">Buen estado</option>
            <option value="Regular">Regular</option>
            <option value="Mal estado">Mal estado</option>
            <option value="No tiene">No tiene </option>
        </select>
        @error('martilloseguridad')
        <small id="martilloseguridadhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
     </div>
      </div>
     @endif

      {{-- Limpeza y orden del vehículo interno y externo --}}
      @if ($currentStep == 6)
      <div class="step-six">
     <div class="form-control">
    <div class="card-header bg-secondary text-white">
      6/8 - Limpieza y orden del vehículo interno y externo
      <br>
    </div>
    <div class="mb-3">
        <label for="limpiezayaseo" class="form-label">Limpieza y aseo interior/exterior del furgón o Quilla *</label>

        <audio id="myAudioLimpiezaFurgon" controls hidden>
        <source src="{{ asset('audios/LimpiezaFurgon.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLimpiezaFurgon"><i class="fa-solid fa-volume-high"></i></button>

        <table class="table table-striped">
         <tr>
            <th>
                Lavado Techo
            </th>
            <td>
            <select class="form-select @error('lavadotecho') is-invalid @enderror" name="lavadotecho" wire:model.defer="lavadotecho" id="lavadotecho">
                <option >--seleccionar--</option>
                <option value="Si (Limpio)">Si (Limpio)</option>
                <option value="Aceptable">Aceptable</option>
                <option value="No (muy sucio)">No (muy sucio)</option>
            </select>
            @error('lavadotecho')
           <small id="lavadotechohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
           @enderror
            </td>
         </tr>
         <tr>
            <th>
                Lavado de Carpa
            </th>
            <td>
            <select class="form-select @error('lavadocarpa') is-invalid @enderror" name="lavadocarpa" wire:model.defer="lavadocarpa" id="lavadocarpa">
                <option >--seleccionar--</option>
                <option value="Si (Limpio)">Si (Limpio)</option>
                <option value="Aceptable">Aceptable</option>
                <option value="No (muy sucio)">No (muy sucio)</option>
            </select>
            @error('lavadocarpa')
           <small id="lavadocarpahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
           @enderror
            </td>
         </tr>
         <tr>
            <th>
                Furgón o quilla sin basura o similar (libre de vidrios)
            </th>
            <td>
            <select class="form-select @error('furgonsinbasura') is-invalid @enderror" name="furgonsinbasura" wire:model.defer="furgonsinbasura" id="furgonsinbasura">
                <option >--seleccionar--</option>
                <option value="Si (Limpio)">Si (Limpio)</option>
                <option value="Aceptable">Aceptable</option>
                <option value="No (muy sucio)">No (muy sucio)</option>
            </select>
            @error('furgonsinbasura')
           <small id="furgonsinbasurahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
           @enderror
            </td>
         </tr>
        </table>

      </div>
      <div class="mb-3">
        <label for="limpiezacabina" class="form-label">Limpieza y estado de la cabina *</label>

        <audio id="myAudioLimpiezaCabina" controls hidden>
        <source src="{{ asset('audios/LimpeizaCabina.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playLimpiezaCabina"><i class="fa-solid fa-volume-high"></i></button>

        <table class="table table-striped">
         <tr>
            <th>
                Interior de cabina limpia
            </th>
            <td>
            <select class="form-select @error('Interiorlimpio') is-invalid @enderror" name="Interiorlimpio" wire:model.defer="Interiorlimpio" id="Interiorlimpio">
                <option >--seleccionar--</option>
                <option value="Si">Si</option>
                <option value="Aceptable">Aceptable</option>
                <option value="No (requiere limpieza/orden)">No (requiere limpieza/orden)</option>
            </select>
            @error('Interiorlimpio')
           <small id="InteriorlimpiohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
           @enderror
            </td>
         </tr>
         <tr>
            <th>
                Interior de cabina ordenada
            </th>
            <td>
            <select class="form-select @error('InteriorOrdenada') is-invalid @enderror" name="InteriorOrdenada" wire:model.defer="InteriorOrdenada" id="InteriorOrdenada">
                <option >--seleccionar--</option>
                <option value="Si">Si</option>
                <option value="Aceptable">Aceptable</option>
                <option value="No (requiere limpieza/orden)">No (requiere limpieza/orden)</option>
            </select>
            @error('InteriorOrdenada')
           <small id="InteriorOrdenadahelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
           @enderror
            </td>
         </tr>
        </table>
      </div>
     </div>
      </div>
     @endif

      {{-- Equipo de Primeros Auxilios --}}
      @if ($currentStep == 7)
      <div class="step-seven">
     <div class="form-control">
    <div class="card-header bg-secondary text-white">
      7/8 - Equipo de Primeros Auxilios
      <br>
    </div>
    <div class="mb-3">
        <label for="botiquin" class="form-label">Vehículo cuenta con botiquín de primeros auxilios.*</label>

        <audio id="myAudioBotiquin" controls hidden>
        <source src="{{ asset('audios/Botiquin.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playBotiquin"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('botiquin') is-invalid @enderror" id="botiquin" wire:model.defer="botiquin">
            <option>--Seleccionar--</option>
            <option value="Si">Si</option>
            <option value="No">No</option>
        </select>
        @error('botiquin')
        <small id="botiquinhelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
     </div>
      </div>
      @endif

      {{-- Responsabilidades del conductor --}}
      @if ($currentStep == 8)
      <div class="step-eight">
     <div class="form-control">
    <div class="card-header bg-secondary text-white">
      8/8 - Responsabilidades del conductor
      <br>
    </div>
    <div class="mb-3">
        <label for="vehiculo" class="form-label">He revisado la carga y acepto el estado de la misma al salir de planta.*</label>

        <audio id="myAudioResponsabilidad" controls hidden>
        <source src="{{ asset('audios/Responsabilidad.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
         </audio>
         <button class=" btn btn-sm btn-primary" wire:click="playResponsabilidad"><i class="fa-solid fa-volume-high"></i></button>

        <select class="form-select @error('vehiculo') is-invalid @enderror" id="vehiculo" wire:model.defer="vehiculo">
            <option>--Seleccionar--</option>
            <option value="Si acepto">Si acepto</option>
            <option value="No acepto">No acepto</option>
        </select>
        @error('vehiculo')
        <small id="vehiculohelpId" class="form-text text-muted invalid-feedback">{{ $message }}</small>
        @enderror
      </div>
     </div>
      </div>
      @endif
      <div class="row mt-5">
        <div class="col-sm-12 col-md-12">
         @if ($currentStep == 1)
             <div class="col-md-6 col-sm-6"></div>
         @endif
         @if ($currentStep == 2 || $currentStep == 3 || $currentStep == 4 || $currentStep == 5 || $currentStep == 6 || $currentStep == 7 || $currentStep == 8)
        <div class="col-md-6 col-sm-6">
        <button class="btn btn-danger" wire:click="decreaseStep()">Atras</button>
        </div>
        @endif
        @if ($currentStep == 1|| $currentStep == 2 || $currentStep == 3 || $currentStep == 4 || $currentStep == 5 || $currentStep == 6 || $currentStep == 7)
        <div class="col-md-6 col-sm-6 d-flex justify-content-end">
        <button class="btn btn-success" wire:click="increaseStep()">Siguiente</button>
        </div>
        @endif
        @if ($currentStep == 8)
        <div class="col-md-6 col-sm-6 d-flex justify-content-end">
        <button class="btn btn-md btn-success" wire:click="GuardarCampos()" wire:loading.attr='disabled' wire:target='GuardarCampos()' class="disabled:opacity-60">
        <div wire:loading>
         <span class="spinner-border spinner-border-md" role="status" aria-hidden="true"></span>
         <span >Loading...</span>
         </div>
         <div wire:loading.remove>
             TERMINAR
         </div>
        </button>
        </div>
        @endif
        </div>
      </div>

</div>
</div>
</div>
</div>
@push('scripts')
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
<script>
Livewire.on('Guardado', function(message){
    Swal.fire({
   position: "top-end",
   icon: "success",
   title: message,
   showConfirmButton: false,
   timer: 1200
 });
 });
 Livewire.on('Errors', function(messages){
    Swal.fire({
  icon: "error",
  title: "Oops...",
  text: messages,
});
 });
</script>
<script>
//   document.addEventListener('livewire:load', function () {
      window.livewire.on('playAudio', () => {
          const audio = document.getElementById('myAudio');
          audio.play();
      });
//   });
   window.livewire.on('playchecks', () => {
          const audio = document.getElementById('myAudiochecks');
          audio.play();
      });

   window.livewire.on('playCD', () => {
       const audio = document.getElementById('myAudioCD');
       audio.play();
   });
   window.livewire.on('playConductor', () => {
       const audio = document.getElementById('myAudioConductor');
       audio.play();
   });
   window.livewire.on('playPlaca', () => {
       const audio = document.getElementById('myAudioPlaca');
       audio.play();
   });
   window.livewire.on('playKm', () => {
       const audio = document.getElementById('myAudioKm');
       audio.play();
   });
   window.livewire.on('playParabrisa', () => {
       const audio = document.getElementById('myAudioParabrisa');
       audio.play();
   });
   window.livewire.on('playRetrovisor', () => {
       const audio = document.getElementById('myAudioRetrovisores');
       audio.play();
   });
   window.livewire.on('playLimpiaparabrisa', () => {
       const audio = document.getElementById('myAudioLimpiaparabrisa');
       audio.play();
   });
   window.livewire.on('playCajaFuerte', () => {
       const audio = document.getElementById('myAudioCajaFuerte');
       audio.play();
   });
   window.livewire.on('playLucesBajas', () => {
       const audio = document.getElementById('myAudioLucesBajas');
       audio.play();
   });
   window.livewire.on('playNeblineros', () => {
       const audio = document.getElementById('myAudioNeblineros');
       audio.play();
   });
   window.livewire.on('playLucesDirecciones', () => {
       const audio = document.getElementById('myAudioLucesDirecciones');
       audio.play();
   });
   window.livewire.on('playLucesParqueo', () => {
       const audio = document.getElementById('myAudioLucesParqueo');
       audio.play();
   });
   window.livewire.on('playLucesFreno', () => {
       const audio = document.getElementById('myAudioLucesFreno');
       audio.play();
   });
   window.livewire.on('playLucesReflectivos', () => {
       const audio = document.getElementById('myAudioLucesReflectivos');
       audio.play();
   });
   window.livewire.on('playFaros', () => {
       const audio = document.getElementById('myAudioFaros');
       audio.play();
   });
   window.livewire.on('playFrenos', () => {
       const audio = document.getElementById('myAudioFrenos');
       audio.play();
   });
   window.livewire.on('playFrenosEmergencia', () => {
       const audio = document.getElementById('myAudioFrenosEmergencia');
       audio.play();
   });
   window.livewire.on('playLiquidoFreno', () => {
       const audio = document.getElementById('myAudioLiquidoFreno');
       audio.play();
   });
   window.livewire.on('playAceiteMotor', () => {
       const audio = document.getElementById('myAudioAceiteMotor');
       audio.play();
   });
   window.livewire.on('playLiquidoRefrigernate', () => {
       const audio = document.getElementById('myAudioLiquidoRefrigernate');
       audio.play();
   });
   window.livewire.on('playBalloneta', () => {
       const audio = document.getElementById('myAudioBalloneta');
       audio.play();
   });
   window.livewire.on('playBocina', () => {
       const audio = document.getElementById('myAudioBocina');
       audio.play();
   });
   window.livewire.on('playRetro', () => {
       const audio = document.getElementById('myAudioRetro');
       audio.play();
   });
   window.livewire.on('playLlantaEmergencia', () => {
       const audio = document.getElementById('myAudioLlantaEmergencia');
       audio.play();
   });
   window.livewire.on('playHidraulica', () => {
       const audio = document.getElementById('myAudioHidraulica');
       audio.play();
   });
   window.livewire.on('playCinturonSeguridad', () => {
       const audio = document.getElementById('myAudioCinturonSeguridad');
       audio.play();
   });
   window.livewire.on('playExtintor', () => {
       const audio = document.getElementById('myAudioExtintor');
       audio.play();
   });
   window.livewire.on('playVelocimetro', () => {
       const audio = document.getElementById('myAudioVelocimetro');
       audio.play();
   });
   window.livewire.on('playTriangulo', () => {
       const audio = document.getElementById('myAudioTriangulo');
       audio.play();
   });
   window.livewire.on('playCono', () => {
       const audio = document.getElementById('myAudioCono');
       audio.play();
   });
   window.livewire.on('playLinterna', () => {
       const audio = document.getElementById('myAudioLinterna');
       audio.play();
   });
   window.livewire.on('playMartillo', () => {
       const audio = document.getElementById('myAudioMartillo');
       audio.play();
   });
   window.livewire.on('playLimpiezaFurgon', () => {
       const audio = document.getElementById('myAudioLimpiezaFurgon');
       audio.play();
   });
   window.livewire.on('playLimpiezaCabina', () => {
       const audio = document.getElementById('myAudioLimpiezaCabina');
       audio.play();
   });
   window.livewire.on('playBotiquin', () => {
       const audio = document.getElementById('myAudioBotiquin');
       audio.play();
   });
   window.livewire.on('playResponsabilidad', () => {
       const audio = document.getElementById('myAudioResponsabilidad');
       audio.play();
   });
</script>
@endpush
