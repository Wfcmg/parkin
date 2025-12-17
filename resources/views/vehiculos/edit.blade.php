@extends('layouts.app')

@section('titulo', 'Editar Vehículo')

@section('contenido')
    <h1>Editar Vehículo</h1>

    <form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Placa *</label>
            <input type="text" name="placa" class="form-control" maxlength="10" required value="{{ old('placa', $vehiculo->placa) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <option value="Automóvil" {{ old('tipo',$vehiculo->tipo)=='Automóvil' ? 'selected':'' }}>Automóvil</option>
                <option value="Motocicleta" {{ old('tipo',$vehiculo->tipo)=='Motocicleta' ? 'selected':'' }}>Motocicleta</option>
                <option value="Camioneta" {{ old('tipo',$vehiculo->tipo)=='Camioneta' ? 'selected':'' }}>Camioneta</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Propietario</label>
            <input type="text" name="propietario" class="form-control" maxlength="100" value="{{ old('propietario', $vehiculo->propietario) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones', $vehiculo->observaciones) }}</textarea>
        </div>

        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
@endsection
