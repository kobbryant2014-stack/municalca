<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\HomepageSetting;
use App\Models\News;
use App\Models\Office;
use App\Models\Service;
use App\Models\TourismGallery;
use App\Models\TourismPlace;
use App\Models\TransparencyLink;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ContentController extends Controller
{
    private array $modules;

    public function __construct()
    {
        $this->modules = $this->modules();
    }

    public function index(string $module)
    {
        $config = $this->config($module);
        $query = $config['model']::query();

        if (! empty($config['with'])) {
            $query->with($config['with']);
        }

        $items = $query->latest()->paginate(15);

        return view('admin.content.index', compact('module', 'config', 'items'));
    }

    public function create(string $module)
    {
        $config = $this->config($module);
        $item = new $config['model'];

        return view('admin.content.form', compact('module', 'config', 'item'));
    }

    public function store(Request $request, string $module)
    {
        $config = $this->config($module);
        $data = $this->validated($request, $config);
        $storedPaths = [];
        $item = new $config['model'];

        try {
            $this->storeUploadedFiles($request, $config, $data, $storedPaths);

            DB::transaction(function () use ($item, $data, $config, $request) {
                $this->fillModel($item, $data, $config, $request);
                $item->save();
            });
        } catch (Throwable $exception) {
            $this->deleteManagedFiles(array_values($storedPaths));
            throw $exception;
        }

        $this->afterMutation($request, 'created', $module, $item);

        return redirect()->route('admin.content.index', $module)->with('status', 'Registro creado correctamente.');
    }

    public function edit(string $module, int $id)
    {
        $config = $this->config($module);
        $item = $config['model']::findOrFail($id);

        return view('admin.content.form', compact('module', 'config', 'item'));
    }

    public function update(Request $request, string $module, int $id)
    {
        $config = $this->config($module);
        $item = $config['model']::findOrFail($id);
        $data = $this->validated($request, $config, true, $item);
        $storedPaths = [];
        $replacedPaths = [];

        try {
            $this->storeUploadedFiles($request, $config, $data, $storedPaths);

            foreach (array_keys($storedPaths) as $target) {
                $replacedPaths[] = $item->getAttribute($target);
            }

            DB::transaction(function () use ($item, $data, $config, $request) {
                $this->fillModel($item, $data, $config, $request);
                $item->save();
            });
        } catch (Throwable $exception) {
            $this->deleteManagedFiles(array_values($storedPaths));
            throw $exception;
        }

        $this->deleteManagedFiles($replacedPaths);
        $this->afterMutation($request, 'updated', $module, $item);

        return redirect()->route('admin.content.index', $module)->with('status', 'Registro actualizado correctamente.');
    }

    public function destroy(Request $request, string $module, int $id)
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);

        $config = $this->config($module);
        $item = $config['model']::findOrFail($id);
        $paths = collect($config['fields'])
            ->filter(fn (array $meta) => ($meta['type'] ?? 'text') === 'file')
            ->keys()
            ->map(fn (string $field) => $config['fields'][$field]['store_as'] ?? $field)
            ->map(fn (string $target) => $item->getAttribute($target))
            ->filter()
            ->values()
            ->all();

        DB::transaction(fn () => $item->delete());
        $this->deleteManagedFiles($paths);
        $this->afterMutation($request, 'deleted', $module, $item);

        return back()->with('status', 'Registro eliminado correctamente.');
    }

    private function config(string $module): array
    {
        abort_unless(isset($this->modules[$module]), 404);
        abort_unless($this->canManageModule($module), 403);

        return $this->modules[$module];
    }

    private function canManageModule(string $module): bool
    {
        $user = Auth::user();

        if ($user?->hasRole('admin')) {
            return true;
        }

        return $user?->hasRole('editor') && in_array($module, ['news', 'announcements', 'galleries'], true);
    }

    private function validated(Request $request, array $config, bool $updating = false, ?Model $item = null): array
    {
        $rules = [];

        foreach ($config['fields'] as $field => $meta) {
            $rules[$field] = $meta['rules'];
            if ($updating && ($meta['type'] ?? 'text') === 'file') {
                $rules[$field] = ['nullable', ...array_slice($meta['rules'], 1)];
            }
        }

        if ($config['model'] === HomepageSetting::class) {
            $rules['key'] = [
                'required',
                'string',
                'max:120',
                Rule::unique('homepage_settings', 'key')->ignore($item?->getKey()),
            ];
        }

        return $request->validate($rules);
    }

    private function fillModel(Model $item, array $data, array $config, Request $request): void
    {
        foreach ($config['fields'] as $field => $meta) {
            $type = $meta['type'] ?? 'text';

            if ($type === 'file') {
                continue;
            }

            if ($type === 'checkbox') {
                $data[$field] = $request->boolean($field);
            }
        }

        if ((! $item->exists || blank($item->getAttribute('slug'))) && (array_key_exists('title', $data) || array_key_exists('name', $data))) {
            $source = $data['title'] ?? $data['name'];
            $data['slug'] = Str::slug($source).'-'.Str::random(5);
        }

        if (array_key_exists('published_at', $config['fields']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($item->isFillable('user_id')) {
            $data['user_id'] = Auth::id();
        }

        $item->fill($data);
    }

    private function storeUploadedFiles(Request $request, array $config, array &$data, array &$storedPaths): void
    {
        foreach ($config['fields'] as $field => $meta) {
            if (($meta['type'] ?? 'text') !== 'file') {
                continue;
            }

            $target = $meta['store_as'] ?? $field;

            if ($request->hasFile($field)) {
                $path = $request->file($field)->store($meta['path'], 'public');
                $data[$target] = $path;
                $storedPaths[$target] = $path;
            }

            if ($target !== $field || ! $request->hasFile($field)) {
                unset($data[$field]);
            }
        }
    }

    private function deleteManagedFiles(array $paths): void
    {
        $managedPaths = collect($paths)
            ->filter(fn ($path) => is_string($path) && $path !== '' && ! Str::startsWith($path, ['assets/', 'http://', 'https://']))
            ->unique()
            ->values()
            ->all();

        if ($managedPaths !== []) {
            Storage::disk('public')->delete($managedPaths);
        }
    }

    private function afterMutation(Request $request, string $action, string $module, Model $item): void
    {
        Cache::forget('public.home.content');
        Cache::forget('public.documents.filters');
        Cache::forget('public.sitemap.urls');

        Log::notice('Administrative content mutation.', [
            'action' => $action,
            'module' => $module,
            'record_id' => $item->getKey(),
            'user_id' => Auth::id(),
            'ip_hash' => $request->ip() ? hash('sha256', $request->ip()) : null,
        ]);
    }

    private function modules(): array
    {
        return [
            'news' => [
                'label' => 'Noticias',
                'model' => News::class,
                'fields' => [
                    'title' => ['label' => 'Título', 'rules' => ['required', 'string', 'max:255']],
                    'category' => ['label' => 'Categoría', 'rules' => ['required', 'string', 'max:120']],
                    'excerpt' => ['label' => 'Resumen', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500']],
                    'body' => ['label' => 'Contenido', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:50000']],
                    'image_path' => ['label' => 'Imagen destacada', 'type' => 'file', 'path' => 'news', 'accept' => 'image/jpeg,image/png,image/webp', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=6000,max_height=6000', 'max:3072']],
                    'is_published' => ['label' => 'Publicado', 'type' => 'checkbox', 'rules' => ['nullable']],
                    'published_at' => ['label' => 'Fecha de publicación', 'type' => 'datetime', 'rules' => ['nullable', 'date']],
                ],
            ],
            'announcements' => [
                'label' => 'Comunicados',
                'model' => Announcement::class,
                'fields' => [
                    'title' => ['label' => 'Título', 'rules' => ['required', 'string', 'max:255']],
                    'summary' => ['label' => 'Resumen', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500']],
                    'body' => ['label' => 'Contenido', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:50000']],
                    'pdf_path' => ['label' => 'PDF opcional', 'type' => 'file', 'path' => 'announcements', 'accept' => 'application/pdf', 'rules' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf,application/x-pdf', 'extensions:pdf', 'max:8192']],
                    'is_published' => ['label' => 'Publicado', 'type' => 'checkbox', 'rules' => ['nullable']],
                    'published_at' => ['label' => 'Fecha de publicación', 'type' => 'datetime', 'rules' => ['nullable', 'date']],
                ],
            ],
            'documents' => [
                'label' => 'Documentos normativos',
                'model' => Document::class,
                'fields' => [
                    'document_category_id' => ['label' => 'Categoría', 'type' => 'select', 'options' => DocumentCategory::class, 'rules' => ['required', 'exists:document_categories,id']],
                    'office_id' => ['label' => 'Gerencia relacionada', 'type' => 'select', 'options' => Office::class, 'nullable' => true, 'rules' => ['nullable', 'exists:offices,id']],
                    'title' => ['label' => 'Título', 'rules' => ['required', 'string', 'max:255']],
                    'type' => ['label' => 'Tipo', 'rules' => ['required', 'string', 'max:120']],
                    'year' => ['label' => 'Año', 'type' => 'number', 'rules' => ['required', 'integer', 'min:2000', 'max:2100']],
                    'description' => ['label' => 'Descripción', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'file_path' => ['label' => 'Archivo PDF', 'type' => 'file', 'path' => 'documents', 'accept' => 'application/pdf', 'rules' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf,application/x-pdf', 'extensions:pdf', 'max:10240']],
                    'published_at' => ['label' => 'Fecha de publicación', 'type' => 'datetime', 'rules' => ['nullable', 'date']],
                ],
            ],
            'galleries' => [
                'label' => 'Galería turística',
                'model' => TourismGallery::class,
                'with' => ['place'],
                'fields' => [
                    'tourism_place_id' => ['label' => 'Atractivo turístico', 'type' => 'select', 'options' => TourismPlace::class, 'rules' => ['required', 'exists:tourism_places,id']],
                    'image_path' => ['label' => 'Imagen', 'type' => 'file', 'path' => 'tourism-gallery', 'accept' => 'image/jpeg,image/png,image/webp', 'rules' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=6000,max_height=6000', 'max:3072']],
                    'caption' => ['label' => 'Leyenda', 'rules' => ['nullable', 'string', 'max:255']],
                    'sort_order' => ['label' => 'Orden', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'tourism' => [
                'label' => 'Atractivos turísticos',
                'model' => TourismPlace::class,
                'fields' => [
                    'name' => ['label' => 'Nombre', 'rules' => ['required', 'string', 'max:255']],
                    'description' => ['label' => 'Descripción', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:20000']],
                    'location' => ['label' => 'Ubicación', 'rules' => ['nullable', 'string', 'max:255']],
                    'main_image_path' => ['label' => 'Imagen principal', 'type' => 'file', 'path' => 'tourism', 'accept' => 'image/jpeg,image/png,image/webp', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=6000,max_height=6000', 'max:3072']],
                    'is_featured' => ['label' => 'Destacado', 'type' => 'checkbox', 'rules' => ['nullable']],
                    'sort_order' => ['label' => 'Orden', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                ],
            ],
            'offices' => [
                'label' => 'Gerencias y oficinas',
                'model' => Office::class,
                'fields' => [
                    'name' => ['label' => 'Nombre', 'rules' => ['required', 'string', 'max:255']],
                    'responsible' => ['label' => 'Responsable', 'rules' => ['nullable', 'string', 'max:255']],
                    'description' => ['label' => 'Descripción', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:10000']],
                    'functions' => ['label' => 'Funciones', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:20000']],
                    'contact_email' => ['label' => 'Correo', 'rules' => ['nullable', 'email', 'max:255']],
                    'phone' => ['label' => 'Teléfono', 'rules' => ['nullable', 'string', 'max:80']],
                ],
            ],
            'services' => [
                'label' => 'Servicios municipales',
                'model' => Service::class,
                'fields' => [
                    'title' => ['label' => 'Título', 'rules' => ['required', 'string', 'max:255']],
                    'category' => ['label' => 'Categoría', 'rules' => ['required', 'string', 'max:120']],
                    'description' => ['label' => 'Descripción', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:5000']],
                    'url' => ['label' => 'Enlace', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'sort_order' => ['label' => 'Orden', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                    'is_active' => ['label' => 'Activo', 'type' => 'checkbox', 'rules' => ['nullable']],
                ],
            ],
            'transparency' => [
                'label' => 'Enlaces de transparencia',
                'model' => TransparencyLink::class,
                'fields' => [
                    'title' => ['label' => 'Título', 'rules' => ['required', 'string', 'max:255']],
                    'url' => ['label' => 'Enlace', 'rules' => ['required', 'url:http,https', 'max:255']],
                    'description' => ['label' => 'Descripción', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:5000']],
                    'sort_order' => ['label' => 'Orden', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
                    'is_active' => ['label' => 'Activo', 'type' => 'checkbox', 'rules' => ['nullable']],
                ],
            ],
            'homepage' => [
                'label' => 'Portada',
                'model' => HomepageSetting::class,
                'fields' => [
                    'key' => ['label' => 'Clave', 'rules' => ['required', 'string', 'max:120']],
                    'value' => ['label' => 'Valor', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
                    'image_file' => ['label' => 'Subir imagen para este valor', 'type' => 'file', 'path' => 'homepage', 'store_as' => 'value', 'accept' => 'image/jpeg,image/png,image/webp', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=6000,max_height=6000', 'max:3072']],
                    'type' => ['label' => 'Tipo', 'rules' => ['required', 'string', 'max:60']],
                ],
            ],
        ];
    }
}
