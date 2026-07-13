@extends('layouts.admin')

@section('title', $config['label'])

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="section-kicker mb-1">Administración</p>
            <h1 class="h3 fw-bold mb-0">{{ $config['label'] }}</h1>
        </div>
        <a class="btn btn-calca" href="{{ route('admin.content.create', $module) }}">Crear registro</a>
    </div>

    <div class="card card-soft">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Registro</th>
                        <th>Detalle</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        @php
                            $recordTitle = $item->title ?? $item->name ?? $item->key ?? $item->caption ?? 'Registro #'.$item->id;
                            $detail = $item->category ?? $item->type ?? $item->responsible ?? $item->url ?? optional($item->place)->name ?? null;
                            $date = $item->published_at ?? $item->created_at;
                            $status = null;

                            if (array_key_exists('is_published', $item->getAttributes())) {
                                $status = $item->is_published ? 'Publicado' : 'Borrador';
                            } elseif (array_key_exists('is_active', $item->getAttributes())) {
                                $status = $item->is_active ? 'Activo' : 'Inactivo';
                            } elseif (array_key_exists('is_featured', $item->getAttributes())) {
                                $status = $item->is_featured ? 'Destacado' : 'Normal';
                            }
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $recordTitle }}</td>
                            <td class="text-secondary">{{ $detail ?: 'Sin detalle' }}</td>
                            <td>{{ optional($date)->format('d/m/Y') }}</td>
                            <td>
                                @if($status)
                                    <span class="badge text-bg-light">{{ $status }}</span>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.content.edit', [$module, $item->id]) }}">Editar</a>
                                @if(auth()->user()?->hasRole('admin'))
                                    <form method="POST" action="{{ route('admin.content.destroy', [$module, $item->id]) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">No hay registros todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
@endsection
