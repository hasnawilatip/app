<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User;
use Illuminate\Validation\ValidationException;



class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    
    /**
     * Where to redirect users after login.
     * Using dynamic property instead of hardcoded value
     *
     * @var string
     */
    protected $redirectTo;

    /**
     * Get the post-registration redirect path.
     *
     * @return string
     */
    public function redirectPath()
    {
        if (auth()->check()) {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            
            Log::info('LoginController@redirectPath called', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'roles' => $user->getRoles()
            ]);
            
            // Check for superadmin first (dengan underscore)
            if ($user->hasRole('super_admin')) {
                Log::info('User has super_admin role, redirecting to admin.dashboard');
                return route('admin.dashboard');
            }

            // Check for superadmin (tanpa underscore)
            if ($user->hasRole('superadmin')) {
                Log::info('User has superadmin role, redirecting to admin.dashboard');
                return route('admin.dashboard');
            }

            // Check for admin role
            if ($user->hasRole('admin')) {
                Log::info('User has admin role, redirecting to admin.dashboard');
                return route('admin.dashboard');
            }

            // Check for admin_lembaga role
            if ($user->hasRole('admin_lembaga')) {
                Log::info('User has admin_lembaga role, redirecting to lembaga dashboard');
                return route('lembaga.dashboard.selector');
            }

            // Check for guru role
            if ($user->hasRole('guru')) {
                Log::info('User has guru role, redirecting to guru.dashboard');
                return route('guru.dashboard');
            }

            // Check for wali_murid role
            if ($user->hasRole('wali_murid')) {
                Log::info('User has wali_murid role, redirecting to wali.beranda');
                return route('wali.beranda');
            }

            // Check for siswa role
            if ($user->hasRole('siswa')) {
                Log::info('User has siswa role, redirecting to siswa.dashboard');
                return route('siswa.dashboard');
            }

            // Default redirect
            Log::info('No specific role matched, redirecting to admin.dashboard (default)');
            return route('admin.dashboard');
        }
        
        // Default fallback if not authenticated
        return route('admin.dashboard');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(Request $request)
    {
        $role = $request->get('role');
        
        // Jika ada parameter role, arahkan ke template yang sesuai
        switch ($role) {
            case 'superadmin':
                return view('auth.login_sneat', ['loginRole' => 'superadmin']);
            case 'yayasan':  
                return view('auth.login_sneat', ['loginRole' => 'yayasan']);
            case 'lembaga':
                return view('auth.login_sneat_lembaga', ['loginRole' => 'lembaga']);
            case 'wali':
                return view('auth.login_sneat_wali', ['loginRole' => 'wali']);  
            case 'guru':
                return view('auth.login_sneat_guru', ['loginRole' => 'guru']);
            case 'siswa':
                return view('auth.login', ['role' => 'siswa']); // Gunakan template Bootstrap untuk siswa
            default:
                // Jika ada template sneat, gunakan itu, jika tidak fallback ke login biasa
                if (view()->exists('auth.login_sneat')) {
                    return view('auth.login_sneat');
                }
                return view('auth.login');
        }
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }
            
            /** @var \App\Models\User $user */
            $user = auth()->user();
            
            // Simpan role yang dipilih ke session jika ada
            if ($request->has('role')) {
                $request->session()->put('selected_role', $request->get('role'));
            }
            
            // Validasi role jika parameter role diberikan
            if ($request->has('role') && !$this->validateUserRole($user, $request->get('role'))) {
                auth()->logout();
                return back()->withErrors(['email' => 'Akun Anda tidak memiliki akses ' . ucfirst($request->get('role')) . '. Silakan pilih akses yang sesuai.']);
            }
            
            // Check if user has any active roles
            if (!$user->activeRoles()->exists()) {
                auth()->logout();
                return back()->withErrors(['email' => 'Akun Anda tidak memiliki role yang aktif. Silakan hubungi administrator.']);
            }

            return $this->sendLoginResponse($request);
        }

        return $this->sendFailedLoginResponse($request);
    }
    
    /**
     * Validate if user has the selected role
     *
     * @param  \App\Models\User  $user
     * @param  string  $selectedRole
     * @return boolean
     */
    protected function validateUserRole($user, $selectedRole)
    {
        switch ($selectedRole) {
            case 'superadmin':
                return $user->hasRole('superadmin');
            case 'yayasan':
                return $user->hasRole('admin') || $user->hasRole('superadmin');
            case 'lembaga':
                return $user->hasRole('admin_lembaga') || $user->hasRole('admin') || $user->hasRole('superadmin');
            case 'wali':
                return $user->hasRole('wali_murid');
            case 'siswa':
                return $user->hasRole('siswa');
            default:
                return true; // Allow login if no specific role requested
        }
    }

    /**
     * Handle a successful authentication attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        Log::info('LoginController@authenticated called', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'roles' => $user->activeRoles()->pluck('role_name', 'lembaga_id')->toArray()
        ]);

        // Check for superadmin first (dengan underscore)
        if ($user->hasRole('super_admin')) {
            Log::info('User has super_admin role, redirecting to admin.dashboard');
            return redirect()->intended(route('admin.dashboard'));
        }

        // Check for superadmin (tanpa underscore)
        if ($user->hasRole('superadmin')) {
            Log::info('User has superadmin role, redirecting to admin.dashboard');
            return redirect()->intended(route('admin.dashboard'));
        }

        // Check for admin role
        if ($user->hasRole('admin')) {
            Log::info('User has admin role, redirecting to admin.dashboard');
            return redirect()->intended(route('admin.dashboard'));
        }

        // Check for admin_lembaga role
        if ($user->hasRole('admin_lembaga')) {
            Log::info('User has admin_lembaga role, redirecting to lembaga dashboard');
            return redirect()->intended(route('lembaga.dashboard.selector'));
        }

        // Check for guru role
        if ($user->hasRole('guru')) {
            Log::info('User has guru role, redirecting to guru.dashboard');
            return redirect()->intended(route('guru.dashboard'));
        }

        // Check for wali_murid role
        if ($user->hasRole('wali_murid')) {
            Log::info('User has wali_murid role, redirecting to wali.beranda');
            return redirect()->intended(route('wali.beranda'));
        }

        // Check for siswa role
        if ($user->hasRole('siswa')) {
            Log::info('User has siswa role, redirecting to siswa.dashboard');
            return redirect()->intended(route('siswa.dashboard'));
        }

        // Default redirect untuk role yang tidak dikenali
        Log::info('No specific role matched, redirecting to admin.dashboard (default)');
        return redirect()->intended(route('admin.dashboard'));
    }
    
    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => ['Email atau password yang Anda masukkan salah. Silakan coba lagi.'],
        ]);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }
    
    /**
    }

    public function showLoginFormSuperAdmin()
    {
        return view('auth.login_sneat_superadmin');
    }

    public function showLoginFormWali()
    {
        return view('auth.login_sneat_wali');
    }

    public function showLoginFormLembaga()
    {
        return view('auth.login_sneat_lembaga');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message', 'Anda telah berhasil logout.');
    }

}
