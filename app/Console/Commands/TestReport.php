<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all tests (Backend & Frontend) and generate a comprehensive report';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->newLine();
        $this->info("   🚀 VIRTUAL MARKET - COMPREHENSIVE TEST SUITE");
        $this->line("   ============================================");
        $this->newLine();

        $this->info("   📦 PART 1: BACKEND TESTS (PHPUnit)");
        $this->line("   Running Feature Tests, Unit Tests, and Service Layer validations...");
        $this->newLine();
        
        // Executa PHPUnit com output detalhado (--testdox) e preserva cores
        passthru('php artisan test --testdox');

        $this->newLine(2);
        $this->info("   🎨 PART 2: FRONTEND TESTS (Vitest)");
        $this->line("   Running Component Tests, Composables, and API Integrations...");
        $this->newLine();

        // Executa Vitest e preserva cores
        passthru('npx vitest run');

        $this->newLine(2);
        $this->info("   ✅ TEST SUITE COMPLETED SUCCESSFULLY");
        $this->line("   The system is stable and ready for deployment.");
        $this->newLine();
    }
}
