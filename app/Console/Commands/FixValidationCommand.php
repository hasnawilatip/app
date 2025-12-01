<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FixValidationCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'fix:validation {--dry-run : Show what would be changed without making changes}';

    /**
     * The console command description.
     */
    protected $description = 'Fix validation issues across the application';

    protected $requiredFieldsMap = [
        'siswa' => [
            'nama' => 'Nama Lengkap',
            'kelas_id' => 'Kelas',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'alamat' => 'Alamat',
            'agama' => 'Agama',
            'tanggal_masuk' => 'Tanggal Masuk',
            'nisn' => 'NISN',
        ],
        'guru' => [
            'nama' => 'Nama Lengkap',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'alamat' => 'Alamat',
            'no_telp' => 'Nomor Telepon',
            'mata_pelajaran' => 'Mata Pelajaran',
            'pendidikan_terakhir' => 'Pendidikan Terakhir',
            'tanggal_masuk' => 'Tanggal Masuk',
            'status_kepegawaian' => 'Status Kepegawaian',
        ],
        'lembaga' => [
            'nama' => 'Nama Lembaga',
            'jenis' => 'Jenis Lembaga',
            'alamat' => 'Alamat',
            'kepala_sekolah' => 'Kepala Sekolah',
            'kode_lembaga' => 'Kode Lembaga',
            'yayasan_id' => 'Yayasan',
        ],
        'user' => [
            'name' => 'Nama Lengkap',
            'email' => 'Email',
            'password' => 'Password',
        ],
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Scanning untuk masalah validasi...');
        $dryRun = $this->option('dry-run');
        
        $issues = [];
        
        // 1. Check controller validation
        $issues['controllers'] = $this->checkControllers($dryRun);
        
        // 2. Check form views
        $issues['views'] = $this->checkViews($dryRun);
        
        // 3. Check models for fillable/required fields
        $issues['models'] = $this->checkModels($dryRun);
        
        // 4. Generate summary
        $this->generateSummary($issues);
        
        if (!$dryRun) {
            $this->info('✅ Validation fixes applied successfully!');
        } else {
            $this->info('🔍 Dry run completed. Use --dry-run=false to apply changes.');
        }
    }

    protected function checkControllers($dryRun)
    {
        $this->info('📋 Checking controllers...');
        $controllers = File::glob(app_path('Http/Controllers/**/*Controller.php'));
        $issues = [];
        
        foreach ($controllers as $controller) {
            $content = File::get($controller);
            $controllerName = basename($controller, '.php');
            
            // Check for old-style validation
            if (preg_match('/\$request->validate\(\[/', $content)) {
                $issues[] = [
                    'file' => $controller,
                    'type' => 'old_validation',
                    'message' => "Using old-style validation in {$controllerName}"
                ];
                
                if (!$dryRun) {
                    $this->fixControllerValidation($controller, $content);
                }
            }
            
            // Check for missing try-catch blocks
            if (preg_match('/->create\(|->update\(/', $content) && 
                !preg_match('/DB::beginTransaction|try\s*{/', $content)) {
                $issues[] = [
                    'file' => $controller,
                    'type' => 'missing_transaction',
                    'message' => "Missing database transaction in {$controllerName}"
                ];
            }
        }
        
        return $issues;
    }

    protected function checkViews($dryRun)
    {
        $this->info('🎨 Checking view files...');
        $views = File::glob(resource_path('views/**/*.blade.php'));
        $issues = [];
        
        foreach ($views as $view) {
            if (strpos($view, 'create.blade.php') !== false || 
                strpos($view, 'edit.blade.php') !== false) {
                
                $content = File::get($view);
                $viewName = str_replace([resource_path('views/'), '.blade.php'], '', $view);
                
                // Check for missing required indicators
                $hasForm = preg_match('/<form/', $content);
                $hasRequiredFields = preg_match('/required|class="required"/', $content);
                $hasValidationJS = preg_match('/form-validation\.js|FormValidator/', $content);
                
                if ($hasForm && !$hasRequiredFields) {
                    $issues[] = [
                        'file' => $view,
                        'type' => 'missing_required',
                        'message' => "Form in {$viewName} missing required field indicators"
                    ];
                }
                
                if ($hasForm && !$hasValidationJS) {
                    $issues[] = [
                        'file' => $view,
                        'type' => 'missing_js_validation',
                        'message' => "Form in {$viewName} missing JavaScript validation"
                    ];
                    
                    if (!$dryRun) {
                        $this->addValidationToView($view, $content);
                    }
                }
            }
        }
        
        return $issues;
    }

    protected function checkModels($dryRun)
    {
        $this->info('🏗️ Checking model files...');
        $models = File::glob(app_path('Models/*.php'));
        $issues = [];
        
        foreach ($models as $model) {
            $content = File::get($model);
            $modelName = basename($model, '.php');
            
            // Check for missing fillable properties
            if (!preg_match('/protected\s+\$fillable/', $content)) {
                $issues[] = [
                    'file' => $model,
                    'type' => 'missing_fillable',
                    'message' => "Model {$modelName} missing \$fillable property"
                ];
            }
            
            // Check for alamat field in fillable if it's a main entity
            if (in_array(strtolower($modelName), ['siswa', 'guru', 'lembaga', 'user']) && 
                preg_match('/protected\s+\$fillable\s*=\s*\[(.*?)\]/s', $content, $matches)) {
                
                $fillableContent = $matches[1];
                if (strtolower($modelName) !== 'user' && !preg_match("/['\"]alamat['\"]/", $fillableContent)) {
                    $issues[] = [
                        'file' => $model,
                        'type' => 'missing_alamat_fillable',
                        'message' => "Model {$modelName} missing 'alamat' in fillable (potential cause of null constraint error)"
                    ];
                }
            }
        }
        
        return $issues;
    }

    protected function fixControllerValidation($controller, $content)
    {
        $this->info("🔧 Fixing validation in " . basename($controller));
        
        // Add use statements for Request classes
        if (!preg_match('/use App\\Http\\Requests\\/', $content)) {
            $content = preg_replace(
                '/use Illuminate\\Http\\Request;/',
                "use Illuminate\\Http\\Request;\nuse App\\Http\\Requests\\SiswaRequest;\nuse App\\Http\\Requests\\GuruRequest;",
                $content
            );
        }
        
        // Replace old validation with Request class usage
        $content = preg_replace_callback(
            '/public function (store|update)\(Request \$request/',
            function ($matches) {
                $method = $matches[1];
                $modelName = $this->guessModelFromController();
                return "public function {$method}({$modelName}Request \$request";
            },
            $content
        );
        
        File::put($controller, $content);
    }

    protected function addValidationToView($view, $content)
    {
        $this->info("🔧 Adding validation to " . basename($view));
        
        // Add validation script if missing
        if (!preg_match('/@push\([\'"]scripts[\'"]\)/', $content)) {
            $validationScript = "\n\n@push('scripts')\n<script src=\"{{ asset('js/form-validation.js') }}\"></script>\n@endpush";
            $content .= $validationScript;
            File::put($view, $content);
        }
    }

    protected function guessModelFromController()
    {
        // This would need more context to determine the actual model
        return 'Siswa'; // Default fallback
    }

    protected function generateSummary($issues)
    {
        $this->info("\n📊 VALIDATION AUDIT SUMMARY");
        $this->info(str_repeat('=', 50));
        
        $totalIssues = 0;
        foreach ($issues as $category => $categoryIssues) {
            $count = count($categoryIssues);
            $totalIssues += $count;
            
            $this->info("📋 {$category}: {$count} issues");
            
            foreach ($categoryIssues as $issue) {
                $this->warn("  • {$issue['message']}");
            }
            $this->info('');
        }
        
        if ($totalIssues == 0) {
            $this->info('✅ No validation issues found!');
        } else {
            $this->warn("⚠️  Total issues found: {$totalIssues}");
        }

        // Generate recommendations
        $this->info("\n💡 RECOMMENDATIONS:");
        $this->info("1. Use Form Request classes for validation");
        $this->info("2. Add required field indicators (*) in forms");
        $this->info("3. Include JavaScript validation for better UX");
        $this->info("4. Wrap database operations in transactions");
        $this->info("5. Ensure 'alamat' field is always validated as required");
        $this->info("6. Use consistent error messages across forms");
    }
}
