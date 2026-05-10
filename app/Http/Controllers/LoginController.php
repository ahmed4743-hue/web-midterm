<?php
    
    namespace App\Http\Controllers;
    
    use App\Models\Login;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;
    
    class loginController extends Controller
    {
        public function show()
        {
            return view('login');
        }
    
        public function authenticate(Request $request)
        {
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ]);
    
            $login = Login::where('username', $request->username)->first();
    
            if (! $login || ! Hash::check($request->password, $login->password)) {
                return back()->withErrors([
                    'username' => 'Invalid username or password.',
                ])->withInput();
            }
    
            // Example: store user info in session
            session(['login_id' => $login->id, 'username' => $login->username]);
    
            return redirect()->intended('/');
        }
    }

