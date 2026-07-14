@extends('layouts.admin')

@section('title', $item->exists ? 'Editar '.$config['label'] : 'Crear '.$config['label'])

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="section-kicker mb-1">{{ $config['label'] }}</p>
            <h1 class="h3 fw-bold mb-0">{{ $item->exists ? 'Editar registro' : 'Crear registro' }}</h1>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('admin.content.index', $module) }}">Volver</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los campos marcados.</strong>
        </div>
    @endif

    <form method="POST" action="{{ $item->exists ? route('admin.content.update', [$module, $item->id]) : route('admin.content.store', $module) }}" enctype="multipart/form-data" class="card card-soft" data-submit-lock>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="row g-4">
                @foreach($config['fields'] as $field => $meta)
                    @php
                        $type = $meta['type'] ?? 'text';
                        $value = old($field, data_get($item, $field));
                        $isRequired = in_array('required', $meta['rules'], true) && ! ($item->exists && $type === 'file');
                    @endphp

                    <div class="{{ in_array($type, ['textarea', 'file'], true) ? 'col-12' : 'col-md-6' }}">
                        @if($type === 'checkbox')
                            <div class="form-check mt-4">
                                <input type="checkbox" name="{{ $field }}" value="1" id="{{ $field }}" class="form-check-input" @checked(old($field, data_get($item, $field)))>
                                <label for="{{ $field }}" class="form-check-label">{{ $meta['label'] }}</label>
                            </div>
                        @else
                            <label for="{{ $field }}" class="form-label fw-semibold">{{ $meta['label'] }}</label>

                            @if($type === 'textarea')
                                <textarea name="{{ $field }}" id="{{ $field }}" rows="6" class="form-control @error($field) is-invalid @enderror" @required($isRequired)>{{ $value }}</textarea>
                            @elseif($type === 'select')
                                @php
                                    $options = ($meta['options'])::query()->orderBy('name')->get();
                                @endphp
                                <select name="{{ $field }}" id="{{ $field }}" class="form-select @error($field) is-invalid @enderror" @required($isRequired)>
                                    @if($meta['nullable'] ?? false)
                                        <option value="">Sin seleccionar</option>
                                    @endif
                                    @foreach($options as $option)
                                        <option value="{{ $option->id }}" @selected((string) $value === (string) $option->id)>{{ $option->name ?? $option->title }}</option>
                                    @endforeach
                                </select>
                            @elseif($type === 'datetime')
                                <input type="datetime-local" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, optional(data_get($item, $field))->format('Y-m-d\TH:i')) }}" class="form-control @error($field) is-invalid @enderror" @required($isRequired)>
                            @elseif($type === 'number')
                                <input type="number" name="{{ $field }}" id="{{ $field }}" value="{{ $value }}" class="form-control @error($field) is-invalid @enderror" @required($isRequired)>
                            @elseif($type === 'file')
                                @php
                                    $storedField = $meta['store_as'] ?? $field;
                                    $currentFile = data_get($item, $storedField);
                                    $currentUrl = null;

                                    if ($currentFile) {
                                        $currentUrl = \Illuminate\Support\Str::startsWith($currentFile, 'assets/')
                                            ? asset($currentFile)
                                            : asset('storage/'.$currentFile);
                                    }
                                @endphp
                                <input type="file" name="{{ $field }}" id="{{ $field }}" class="form-control @error($field) is-invalid @enderror" @if($meta['accept'] ?? null) accept="{{ $meta['accept'] }}" @endif @required($isRequired)>
                                @if($currentUrl)
                                    <div class="mt-2 small">
                                        Archivo actual: <a href="{{ $currentUrl }}" target="_blank" rel="noopener">ver archivo</a>
                                    </div>
                                @endif
                            @else
                                <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" value="{{ $value }}" class="form-control @error($field) is-invalid @enderror" @required($isRequired)>
                            @endif

                            @error($field)
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.content.index', $module) }}">Cancelar</a>
            <button class="btn btn-calca" type="submit" data-submit-label="Guardando...">Guardar</button>
        </div>
    </form>
@endsection
