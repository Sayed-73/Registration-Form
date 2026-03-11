<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // সঠিক ইমপোর্ট
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index(): View
    {
        return view('user');
    }

 public function store(Request $request): RedirectResponse
{
    // ১. ভ্যালিডেশন (ব্লেড ফাইলের name="" এর সাথে হুবহু মিল থাকতে হবে)
    $request->validate([
        'extension_number'   => 'required|unique:user,extension_number',
        'full_name'          => 'required|string|max:255',
        'email'              => 'required|email|unique:user,email',
        'official_email'     => 'required|email|unique:user,official_email',
        'mobile_no'          => 'required',
        'password'           => 'required|string|min:8', // 'password' এর বদলে 'min:8'
        'company_name'       => 'required|string|max:255',
        'voip_user_name'     => 'required|string|max:255',
        'responsible_person' => 'nullable',
        'department'         => 'required',
    ]);

    // ২. ডেটাবেসে সেভ করা
    User::create([
        'extension_number'   => $request->extension_number,
        'full_name'          => $request->full_name,
        'company_name'       => $request->company_name,
        'voip_user_name'     => $request->voip_user_name,
        'responsible_person' => $request->responsible_person,
        'email'              => $request->email,
        'official_email'     => $request->official_email,
        'mobile_no'          => $request->country_code . $request->mobile_no,
        'password'           => bcrypt($request->password),
        'department'         => $request->department,
        'status'             => 'Inactive',
    ]);

    // return redirect('/user/view')->with('success', 'Registration Successful!');


    return back()->with('success', 'Submit Successful!');
    // return redirect('/student/view')->with('success', 'Registration Successful!');

    return redirect('/user/view');
}


public function view(Request $request) {
    
    $search = $request->input('search'); 

    if ($search) {
        $users = user::where('full_name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('department', 'LIKE', "%$search%")
                     ->paginate(10);
    } else {
       $users = User::simplePaginate(3);
    // // Controller-e eivabe thaka dorkar:
    //        $users = YourModel::paginate(2); 
    }

    // compact এর ভেতরে 'search' ভেরিয়েবলটিও পাঠান যাতে ইনপুট বক্সে লেখাটি থেকে যায়
    return view('user-view', compact('users', 'search'));
}

public function status($id)
{
$user = User::find($id);

if($user->status==1){
$user->status=0;
}else{
$user->status=1;
}

$user->save();

return redirect()->back();
}

public function delete($id)
{
$user = User::find($id);

$user->delete();

return redirect()->back()->with('message','User Deleted Successfully');
}


}