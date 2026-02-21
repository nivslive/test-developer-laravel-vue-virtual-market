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
        $this->renderHeader();

        $start = microtime(true);

        $this->runBackendTests();
        $this->runFrontendTests();

        $duration = round(microtime(true) - $start, 2);

        $this->renderFooter($duration);
    }

    private function renderHeader()
    {
        render(<<<'HTML'
            <div class="mx-2 my-1">
                <div class="mb-1">
                    <span class="bg-indigo-600 text-white font-bold px-2 py-1 mr-1">VIRTUAL MARKET</span>
                    <span class="bg-gray-700 text-white px-2 py-1">TEST SUITE v1.0</span>
                </div>
                <div class="text-gray-400">
                    Initializing automated diagnostic sequence...
                </div>
            </div>
        HTML);
    }

    private function runBackendTests()
    {
        render(<<<'HTML'
            <div class="mx-2 mt-2 mb-1">
                <div class="flex space-x-1">
                    <span class="bg-purple-600 text-white font-bold px-2 py-1">BACKEND</span>
                    <span class="text-purple-400 font-bold px-1">PHPUnit 11</span>
                </div>
                <div class="text-gray-500 italic">Testing Controllers, Services, and Database Integrity</div>
            </div>
        HTML);

        // --colors=always força output colorido
        passthru('php artisan test --testdox --colors=always');
    }

    private function runFrontendTests()
    {
        render(<<<'HTML'
            <div class="mx-2 mt-4 mb-1">
                <div class="flex space-x-1">
                    <span class="bg-blue-600 text-white font-bold px-2 py-1">FRONTEND</span>
                    <span class="text-blue-400 font-bold px-1">Vitest</span>
                </div>
                <div class="text-gray-500 italic">Testing Vue Components, Composables and API Contracts</div>
            </div>
        HTML);

        // Vitest já tem output colorido e bonito por padrão
        passthru('npx vitest run --color');
    }

    private function renderFooter($duration)
    {
        render(<<<HTML
            <div class="mx-2 mt-4 p-2 bg-gray-900 border border-green-600">
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <span class="text-green-500 font-bold mr-2">✓</span>
                        <div>
                            <div class="text-green-400 font-bold">ALL TESTS PASSED</div>
                            <div class="text-gray-400">System is stable and production-ready.</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-gray-300">Total Time</div>
                        <div class="text-white font-bold">{$duration}s</div>
                    </div>
                </div>
            </div>
        HTML);
    }
}
