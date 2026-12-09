<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleCommand extends Command
{
    protected $signature = 'make:module {name}';

    protected $description = 'Create a module with its basic architecture';

    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));

        $basePath = base_path("modules/{$name}");

        if (File::exists($basePath)) {
            $this->error("Module {$name} already exists.");

            return self::FAILURE;
        }

        // Create module directories
        $directories = [
            'Enums',
            'Database/Factories',
            'Database/Migrations',
            'Database/Seeders',
            'Models',
            'Providers',
            'Routes',
            'Services',
            'Repositories',
        ];

        foreach ($directories as $directory) {
            File::makeDirectory(
                "{$basePath}/{$directory}",
                0755,
                true
            );
        }

        // Create Repository Interface
        $this->createFile(
            "{$basePath}/Repositories/{$name}RepositoryInterface.php",
            $this->repositoryInterfaceStub($name)
        );

        // Create Repository
        $this->createFile(
            "{$basePath}/Repositories/{$name}Repository.php",
            $this->repositoryStub($name)
        );

        // Create Service Provider
        $this->createFile(
            "{$basePath}/Providers/{$name}ServiceProvider.php",
            $this->serviceProviderStub($name)
        );

        // Register Module Service Provider
        if (! $this->registerModuleProvider($name)) {
            $this->warn(
                'Module created, but provider registration failed. '
                .'Please register it manually in AppServiceProvider.'
            );

            return self::FAILURE;
        }

        $this->info("Module {$name} created successfully!");
        $this->info('Repository and Service Provider registered.');

        return self::SUCCESS;
    }

    private function createFile(string $path, string $content): void
    {
        File::put($path, $content);
    }

    private function repositoryInterfaceStub(string $name): string
    {
        return <<<PHP
<?php

namespace Modules\\{$name}\\Repositories;

interface {$name}RepositoryInterface
{
    //
}

PHP;
    }

    private function repositoryStub(string $name): string
    {
        return <<<PHP
<?php

namespace Modules\\{$name}\\Repositories;

class {$name}Repository implements {$name}RepositoryInterface
{
    //
}

PHP;
    }

    private function serviceProviderStub(string $name): string
    {
        return <<<PHP
<?php

namespace Modules\\{$name}\\Providers;

use Illuminate\\Support\\ServiceProvider;
use Modules\\{$name}\\Repositories\\{$name}Repository;
use Modules\\{$name}\\Repositories\\{$name}RepositoryInterface;

class {$name}ServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        \$this->app->singleton(
            {$name}RepositoryInterface::class,
            {$name}Repository::class
        );
    }

    public function boot(): void
    {
        //
    }
}

PHP;
    }


    private function registerModuleProvider(string $name): bool
    {
        $path = base_path('bootstrap/providers.php');

        if (! File::exists($path)) {
            return false;
        }

        $providers = require $path;

        $provider = "Modules\\{$name}\\Providers\\{$name}ServiceProvider";

        // Prevent duplicate registration
        if (in_array($provider, $providers, true)) {
            return true;
        }

        $providers[] = $provider;

        $content = "<?php\n\nreturn [\n";

        foreach ($providers as $registeredProvider) {
            $content .= "    \\{$registeredProvider}::class,\n";
        }

        $content .= "];\n";

        File::put($path, $content);

        return true;
    }

}
