<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:module {name : El nombre del módulo en PascalCase}
                            {--full : Genera estructura completa con Controllers, Services y Requests}
                            {--api : Genera solo rutas API}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un nuevo módulo con arquitectura hexagonal completa';

    protected string $moduleName;
    protected string $modulePath;
    protected bool $fullScaffold;
    protected bool $apiOnly;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->moduleName = $this->argument('name');
        $this->fullScaffold = $this->option('full');
        $this->apiOnly = $this->option('api');
        
        // Validar nombre del módulo
        if (!$this->isValidModuleName($this->moduleName)) {
            $this->error('❌ El nombre del módulo debe estar en PascalCase (ej: UserProfile, ProductInventory)');
            return 1;
        }

        $this->modulePath = base_path("modules/{$this->moduleName}");

        // Verificar si el módulo ya existe
        if (File::exists($this->modulePath)) {
            $this->error("❌ El módulo '{$this->moduleName}' ya existe!");
            return 1;
        }

        $this->info("🚀 Creando módulo: {$this->moduleName}");
        $this->newLine();

        try {
            // Crear estructura de carpetas
            $this->createDirectoryStructure();
            
            // Crear archivos base
            $this->createEntity();
            $this->createRepositoryInterface();
            $this->createModel();
            $this->createMapper();
            $this->createRepositoryImplementation();
            $this->createRoutes();

            // Si --full, crear estructura adicional
            if ($this->fullScaffold) {
                $this->createService();
                $this->createController();
                $this->createRequest();
            }

            $this->newLine();
            $this->info('📦 Regenerando autoload de Composer...');
            exec('composer dump-autoload -q 2>&1', $output, $returnCode);
            
            if ($returnCode !== 0) {
                $this->warn('⚠️  No se pudo regenerar autoload automáticamente. Ejecuta: composer dump-autoload');
            } else {
                $this->line('   ✓ Autoload regenerado');
            }

            $this->newLine();
            $this->displaySuccess();

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Error al crear el módulo: {$e->getMessage()}");
            
            // Limpiar en caso de error
            if (File::exists($this->modulePath)) {
                File::deleteDirectory($this->modulePath);
                $this->warn('🧹 Limpieza completada: archivos parciales eliminados');
            }
            
            return 1;
        }
    }

    /**
     * Valida que el nombre del módulo esté en PascalCase
     */
    protected function isValidModuleName(string $name): bool
    {
        return preg_match('/^[A-Z][a-zA-Z0-9]*$/', $name);
    }

    /**
     * Crea la estructura de carpetas del módulo
     */
    protected function createDirectoryStructure(): void
    {
        $this->info('📁 Creando estructura de carpetas...');

        $directories = [
            'Application/Services',
            'Domain/Contracts/Repositories',
            'Domain/Entities',
            'Infrastructure/Eloquent/Criteria',
            'Infrastructure/Eloquent/Mappers',
            'Infrastructure/Eloquent/Models',
            'Infrastructure/Eloquent/Repositories',
            'Routes',
        ];

        if ($this->fullScaffold) {
            $directories[] = 'Infrastructure/Http/Controllers';
            $directories[] = 'Infrastructure/Http/Requests';
        }

        $directories[] = 'Routes/Api';

        foreach ($directories as $directory) {
            File::makeDirectory("{$this->modulePath}/{$directory}", 0755, true);
        }

        $this->line('   ✓ Estructura de carpetas creada');
    }

    /**
     * Crea la Entity
     */
    protected function createEntity(): void
    {
        $this->info('🏗️  Creando Entity...');

        $stub = $this->getStub('entity');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Domain/Entities/{$this->moduleName}Entity.php";
        File::put($path, $content);

        $this->line("   ✓ {$this->moduleName}Entity.php");
    }

    /**
     * Crea el Repository Interface
     */
    protected function createRepositoryInterface(): void
    {
        $this->info('📋 Creando Repository Interface...');

        $stub = $this->getStub('repository-interface');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Domain/Contracts/Repositories/{$this->moduleName}Repository.php";
        File::put($path, $content);

        $this->line("   ✓ {$this->moduleName}Repository.php");
    }

    /**
     * Crea el Model
     */
    protected function createModel(): void
    {
        $this->info('🗄️  Creando Model...');

        $stub = $this->getStub('model');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Infrastructure/Eloquent/Models/{$this->moduleName}.php";
        File::put($path, $content);

        $this->line("   ✓ {$this->moduleName}.php");
    }

    /**
     * Crea el Mapper
     */
    protected function createMapper(): void
    {
        $this->info('🔄 Creando Mapper...');

        $stub = $this->getStub('mapper');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Infrastructure/Eloquent/Mappers/{$this->moduleName}Mapper.php";
        File::put($path, $content);

        $this->line("   ✓ {$this->moduleName}Mapper.php");
    }

    /**
     * Crea el Repository Implementation
     */
    protected function createRepositoryImplementation(): void
    {
        $this->info('💾 Creando Repository Implementation...');

        $stub = $this->getStub('repository');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Infrastructure/Eloquent/Repositories/Eloquent{$this->moduleName}Repository.php";
        File::put($path, $content);

        $this->line("   ✓ Eloquent{$this->moduleName}Repository.php");
    }

    /**
     * Crea los archivos de rutas
     */
    protected function createRoutes(): void
    {
        $this->info('🛣️  Creando archivos de rutas...');

        // Ruta web
        if (!$this->apiOnly) {
            $stub = $this->getStub('routes-web');
            $content = $this->replacePlaceholders($stub);
            $path = "{$this->modulePath}/Routes/" . Str::lower($this->moduleName) . ".php";
            File::put($path, $content);
            $this->line("   ✓ routes/" . Str::lower($this->moduleName) . ".php");
        }

        // Ruta API
        $stub = $this->getStub('routes-api');
        $content = $this->replacePlaceholders($stub);
        $path = "{$this->modulePath}/Routes/Api/" . Str::lower($this->moduleName) . ".php";
        File::put($path, $content);
        $this->line("   ✓ routes/Api/" . Str::lower($this->moduleName) . ".php");
    }

    /**
     * Crea el Service (--full)
     */
    protected function createService(): void
    {
        $this->info('⚙️  Creando Service...');

        $stub = $this->getStub('service');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Application/{$this->moduleName}StoreService.php";
        File::put($path, $content);

        $this->line("   ✓ {$this->moduleName}StoreService.php");
    }

    /**
     * Crea el Controller (--full)
     */
    protected function createController(): void
    {
        $this->info('🎮 Creando Controllers...');

        // Index Controller
        $stub = $this->getStub('controller-index');
        $content = $this->replacePlaceholders($stub);
        $path = "{$this->modulePath}/Infrastructure/Http/Controllers/{$this->moduleName}Controller.php";
        File::put($path, $content);
        $this->line("   ✓ {$this->moduleName}Controller.php (Index)");

        // Store Controller
        $stub = $this->getStub('controller-store');
        $content = $this->replacePlaceholders($stub);
        $path = "{$this->modulePath}/Infrastructure/Http/Controllers/{$this->moduleName}StoreController.php";
        File::put($path, $content);
        $this->line("   ✓ {$this->moduleName}StoreController.php");
    }

    /**
     * Crea el Request (--full)
     */
    protected function createRequest(): void
    {
        $this->info('📝 Creando Request...');

        $stub = $this->getStub('request');
        $content = $this->replacePlaceholders($stub);

        $path = "{$this->modulePath}/Infrastructure/Http/Requests/{$this->moduleName}StoreRequest.php";
        File::put($path, $content);

        $this->line("   ✓ {$this->moduleName}StoreRequest.php");
    }

    /**
     * Obtiene el contenido de un stub
     */
    protected function getStub(string $type): string
    {
        $stubPath = base_path("stubs/module/{$type}.stub");
        
        if (!File::exists($stubPath)) {
            // Si no existe el stub, usar uno por defecto inline
            return $this->getDefaultStub($type);
        }

        return File::get($stubPath);
    }

    /**
     * Reemplaza los placeholders en el stub
     */
    protected function replacePlaceholders(string $stub): string
    {
        $replacements = [
            '{{ModuleName}}' => $this->moduleName,
            '{{moduleName}}' => Str::camel($this->moduleName),
            '{{module_name}}' => Str::snake($this->moduleName),
            '{{module-name}}' => Str::kebab($this->moduleName),
            '{{MODULE_NAME}}' => Str::upper(Str::snake($this->moduleName)),
        ];

        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $stub
        );
    }

    /**
     * Stubs por defecto si no existen archivos de stub
     */
    protected function getDefaultStub(string $type): string
    {
        $stubs = [
            'entity' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class {{ModuleName}}Entity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private string $name,
        private bool $isActive = true,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }
}
STUB,

            'repository-interface' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Domain\Contracts\Repositories;

use Modules\Shared\Domain\Contracts\Repositories\RepositoryInterface;
use Modules\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;

interface {{ModuleName}}Repository extends RepositoryInterface, CriteriaInterface
{
    public function store(array $data);
    
    public function update(int $id, array $data);
}
STUB,

            'model' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class {{ModuleName}} extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = '{{module_name}}s';

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
STUB,

            'mapper' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Infrastructure\Eloquent\Mappers;

use Modules\{{ModuleName}}\Domain\Entities\{{ModuleName}}Entity;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class {{ModuleName}}Mapper extends ModelMapperAbstract
{
    public static function toEntity($model): {{ModuleName}}Entity
    {
        $data = self::modelToArray($model);

        return new {{ModuleName}}Entity(
            $data['id'] ?? null,
            $data['name'],
            $data['is_active'] ?? true,
        );
    }

    public static function toFillableArray($entity): array
    {
        return [
            'name' => $entity->getName(),
            'is_active' => $entity->isActive(),
        ];
    }
}
STUB,

            'repository' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Infrastructure\Eloquent\Repositories;

use Modules\{{ModuleName}}\Infrastructure\Eloquent\Models\{{ModuleName}};
use Modules\{{ModuleName}}\Infrastructure\Eloquent\Mappers\{{ModuleName}}Mapper;
use Modules\{{ModuleName}}\Domain\Contracts\Repositories\{{ModuleName}}Repository;
use Modules\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class Eloquent{{ModuleName}}Repository extends EloquentRepositoryAbstract implements {{ModuleName}}Repository
{
    public function entity()
    {
        return {{ModuleName}}::class;
    }

    public function mapper()
    {
        return {{ModuleName}}Mapper::class;
    }

    public function store(array $data)
    {
        $model = $this->entity->create($data);
        return $this->mapper->toEntity($model);
    }

    public function update(int $id, array $data)
    {
        $model = $this->entity->findOrFail($id);
        $model->update($data);
        return $this->mapper->toEntity($model->fresh());
    }
}
STUB,

            'routes-web' => <<<'STUB'
<?php

use Illuminate\Support\Facades\Route;

/**
 * Rutas web del módulo {{ModuleName}}
 */

Route::middleware(['web'])
    ->prefix('{{module-name}}')
    ->name('{{moduleName}}.')
    ->group(function () {
        Route::get('/', function () {
            return response()->json([
                'module' => '{{ModuleName}}',
                'status' => 'active',
            ]);
        })->name('index');
    });
STUB,

            'routes-api' => <<<'STUB'
<?php

use Illuminate\Support\Facades\Route;

/**
 * Rutas API del módulo {{ModuleName}}
 */

Route::prefix('{{module-name}}')
    ->name('api.{{moduleName}}.')
    ->group(function () {
        Route::get('/', function () {
            return response()->json([
                'success' => true,
                'module' => '{{ModuleName}}',
                'data' => [],
            ]);
        })->name('list');
    });
STUB,

            'service' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Application;

use Modules\{{ModuleName}}\Domain\Contracts\Repositories\{{ModuleName}}Repository;

class {{ModuleName}}StoreService
{
    public function __construct(
        private {{ModuleName}}Repository $repository
    ) {}

    public function __invoke(
        string $name,
        bool $isActive = true
    ) {
        return $this->repository->store([
            'name' => $name,
            'is_active' => $isActive,
        ]);
    }
}
STUB,

            'controller-index' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\{{ModuleName}}\Domain\Contracts\Repositories\{{ModuleName}}Repository;

class {{ModuleName}}Controller extends Controller
{
    public function __construct(
        protected {{ModuleName}}Repository $repository
    ) {}

    public function __invoke(Request $request)
    {
        return Inertia::render('{{ModuleName}}/Index', [
            'items' => $this->repository->allPagination(10),
        ]);
    }
}
STUB,

            'controller-store' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\{{ModuleName}}\Application\{{ModuleName}}StoreService;
use Modules\{{ModuleName}}\Infrastructure\Http\Requests\{{ModuleName}}StoreRequest;

class {{ModuleName}}StoreController extends Controller
{
    public function __construct(
        protected {{ModuleName}}StoreService $service
    ) {}

    public function __invoke({{ModuleName}}StoreRequest $request)
    {
        $this->service->__invoke(
            $request->name,
            $request->is_active ?? true
        );

        return redirect()
            ->route('{{moduleName}}.index')
            ->with('success', 'Creado exitosamente');
    }
}
STUB,

            'request' => <<<'STUB'
<?php

namespace Modules\{{ModuleName}}\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class {{ModuleName}}StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.max' => 'El nombre no puede tener más de 255 caracteres',
        ];
    }
}
STUB,
        ];

        return $stubs[$type] ?? '';
    }

    /**
     * Muestra el mensaje de éxito con instrucciones
     */
    protected function displaySuccess(): void
    {
        $this->info("✅ Módulo '{$this->moduleName}' creado exitosamente!");
        $this->newLine();

        $this->line('📍 Ubicación: ' . $this->modulePath);
        $this->newLine();

        $this->comment('📚 Próximos pasos:');
        $this->line('   1. Crear migración: php artisan make:migration create_' . Str::snake($this->moduleName) . 's_table');
        $this->line('   2. Ajustar la Entity en: Domain/Entities/' . $this->moduleName . 'Entity.php');
        $this->line('   3. Ajustar el Model en: Infrastructure/Eloquent/Models/' . $this->moduleName . '.php');
        $this->line('   4. Actualizar Mapper con los campos correctos');
        
        if ($this->fullScaffold) {
            $this->line('   5. Personalizar Controllers y Requests según necesidades');
        }

        $this->newLine();
        $this->comment('🔍 Verificar:');
        $this->line('   • php artisan route:list --path=' . Str::kebab($this->moduleName));
        $this->line('   • php artisan tinker → app(\'Modules\\' . $this->moduleName . '\\Domain\\Contracts\\Repositories\\' . $this->moduleName . 'Repository\')');
        
        $this->newLine();
        $this->info('📖 Documentación completa en: modules/QUICK-START.md');
    }
}
