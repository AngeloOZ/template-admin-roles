<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeFeatureModule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:feature-module {name : The name of the feature module}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new feature module with frontend structure (components, hooks, pages, types)';

    /**
     * Execute the console command.
     */
    public function handle(Filesystem $files): int
    {
        $name = $this->argument('name');
        $modulePath = resource_path("js/features/{$name}");

        // Check if module already exists
        if ($files->isDirectory($modulePath)) {
            $this->error("Module '{$name}' already exists!");
            return 1;
        }

        // Create directories
        $this->createDirectories($files, $modulePath);

        // Create files
        $this->createIndexPage($files, $modulePath, $name);
        $this->createComponentsIndex($files, $modulePath);
        $this->createHooksIndex($files, $modulePath);
        $this->createTypesIndex($files, $modulePath);

        $this->info("Feature module '{$name}' created successfully!");
        $this->info("Path: resources/js/features/{$name}");

        return 0;
    }

    protected function createDirectories(Filesystem $files, string $modulePath): void
    {
        $directories = [
            $modulePath,
            "{$modulePath}/components",
            "{$modulePath}/hooks",
            "{$modulePath}/pages",
            "{$modulePath}/types",
        ];

        foreach ($directories as $dir) {
            $files->makeDirectory($dir, 0755, true, true);
        }

        $this->line("✓ Created directories");
    }

    protected function createIndexPage(Filesystem $files, string $modulePath, string $name): void
    {
        $content = <<<'TSX'
import { usePage } from '@inertiajs/react'
import type { SharedData } from '@/types'

export default function Index() {
    const { props } = usePage<SharedData>()

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-3xl font-bold tracking-tight text-gray-900">
                    Welcome
                </h1>
                <p className="mt-2 text-sm text-gray-700">
                    Configure your component props above.
                </p>
            </div>
        </div>
    )
}
TSX;

        $files->put("{$modulePath}/pages/index.tsx", $content);
        $this->line("✓ Created pages/index.tsx");
    }

    protected function createComponentsIndex(Filesystem $files, string $modulePath): void
    {
        $content = <<<'TS'
// Export your components here
// Example: export { MyComponent } from './my-component'
TS;

        $files->put("{$modulePath}/components/index.ts", $content);
        $this->line("✓ Created components/index.ts");
    }

    protected function createHooksIndex(Filesystem $files, string $modulePath): void
    {
        $content = <<<'TS'
// Export your hooks here
// Example: export { useMyHook } from './use-my-hook'
TS;

        $files->put("{$modulePath}/hooks/index.ts", $content);
        $this->line("✓ Created hooks/index.ts");
    }

    protected function createTypesIndex(Filesystem $files, string $modulePath): void
    {
        $content = <<<'TS'
// Export your types here
// Example: export type { MyType } from './my-type'
TS;

        $files->put("{$modulePath}/types/index.ts", $content);
        $this->line("✓ Created types/index.ts");
    }
}
