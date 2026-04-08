<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Login;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── Show Login form ────────────────────────────────────────────────────────
    public function showLogin()
    {
        if (session('user_id')) {
            return $this->redirectToDashboard();
        }
        return view('auth.login');
    }

    // ── Handle Login ───────────────────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $login = Login::where('Username', $request->email)->first();

        if (!$login) {
            return back()->withErrors(['email' => 'No account found with that email.'])->withInput();
        }

        // Support both bcrypt and legacy MD5
        $passwordValid = false;
        if (Hash::check($request->password, $login->Password)) {
            $passwordValid = true;
        } elseif (md5($request->password) === $login->Password) {
            // Upgrade legacy MD5 to bcrypt
            $login->update(['Password' => Hash::make($request->password)]);
            $passwordValid = true;
        }

        if (!$passwordValid) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        if (!$login->Status) {
            return back()->withErrors(['email' => 'Your account is not active. Please contact admin.'])->withInput();
        }

        $user = User::find($login->Reg_id);
        if (!$user) {
            return back()->withErrors(['email' => 'User record not found.'])->withInput();
        }

        // Store session
        $user->update(['last_seen_at' => now()]);
        session([
            'user_id'   => $user->Reg_id,
            'email'     => $user->Email,
            'name'      => $user->F_name . ' ' . $user->L_name,
            'role'      => $login->Role_id,
            'role_name' => $login->getRole(),
        ]);

        return redirect()->route('dashboard');
    }

    // ── Show Register form ─────────────────────────────────────────────────────
    public function showRegister()
    {
        if (session('user_id')) {
            return $this->redirectToDashboard();
        }
        $districts = District::orderBy('Dis_name')->get();
        return view('auth.register', compact('districts'));
    }

    // ── Handle Registration (customers only) ──────────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'fname'      => 'required|string|max:50',
            'lname'      => 'required|string|max:50',
            'email'      => 'required|email|unique:tbl_registration,Email',
            'password'   => 'required|string|min:6|confirmed',
            'mobile'     => 'required|string|max:15',
            'gender'     => 'required|in:Male,Female',
            'dob'        => 'nullable|date|before:today',
            'house_name' => 'required|string|max:70',
            'city'       => 'required|string|max:20',
            'district'   => 'required|exists:tbl_district,Dis_id',
        ], [], [
            'district' => 'county',
        ]);

        $user = User::create([
            'F_name'     => $request->fname,
            'L_name'     => $request->lname,
            'Email'      => $request->email,
            'Mobile'     => $request->mobile,
            'Gender'     => $request->gender,
            'DOB'        => $request->dob,
            'House_name' => $request->house_name,
            'City'       => $request->city,
            'Dis_id'     => $request->district,
            'Status'     => 1,
            'Image'      => 'default.jpg',
        ]);

        Login::create([
            'Username' => $request->email,
            'Password' => Hash::make($request->password),
            'Role_id'  => 1, // Customer
            'Reg_id'   => $user->Reg_id,
            'Status'   => 1,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful! You can now log in.');
    }

    // ── Logout ─────────────────────────────────────────────────────────────────
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }

    // ── Dashboard redirect by role ─────────────────────────────────────────────
    public function dashboard()
    {
        return $this->redirectToDashboard();
    }

    // ── Internal helper ────────────────────────────────────────────────────────
    protected function redirectToDashboard()
    {
        return match((int) session('role')) {
            0       => redirect()->route('admin.home'),
            1       => redirect()->route('customer.home'),
            2       => redirect()->route('staff.home'),
            default => redirect()->route('login'),
        };
    }
}
