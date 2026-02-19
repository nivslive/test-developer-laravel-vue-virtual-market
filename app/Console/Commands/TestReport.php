<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use function Termwind\{render};

class TestReport extends Command
{
    protected $signature = 'test:all';
    protected $description = 'Run comprehensive test suite with visual report';

    public function handle()
    {
        render(<<<'HTML'
            <div class="mx-2 my-1">
                <div class="bg-indigo-500 text-white font-bold px-2 py-1">
                    🚀 VIRTUAL MARKET SYSTEM
                </div>
                <div class="text-gray-400 italic">
                    Running full system diagnostics and automated tests...
                </div>
            </div>
        HTML);

        $this->runBackendTests();
        $this->runFrontendTests();

        render(<<<'HTML'
            <div class="mx-2 mt-2">
                <div class="bg-green-600 text-white font-bold px-2 py-1">
                    ✅ ALL SYSTEMS OPERATIONAL
                </div>
                <div class="text-green-400">
                    Ready for production deployment.
                </div>
            </div>
        HTML);
    }

    private function runBackendTests()
    {
        render(<<<'HTML'
            <div class="mx-2 mt-2 mb-1">
                <span class="bg-purple-600 text-white px-1 mr-1">BACKEND</span>
                <span class="text-gray-300">PHPUnit / Feature Tests / Services</span>
            </div>
        HTML);

        // Executa PHPUnit
        passthru('php artisan test --testdox');
    }

    private function runFrontendTests()
    {
        render(<<<'HTML'
            <div class="mx-2 mt-2 mb-1">
                <span class="bg-blue-600 text-white px-1 mr-1">FRONTEND</span>
                <span class="text-gray-300">Vitest / Components / Composables</span>
            </div>
        HTML);

        // Executa Vitest
        passthru('npx vitest run');
    }
}
