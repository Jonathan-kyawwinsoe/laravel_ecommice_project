<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    //admin home page
    public function dashboard()
    {
        return view('admin.dashboard.dashboard');
    }
    // create admin page
    public function createNewAdminPage()
    {
        return view('admin.account.newAdmin');

    }
    // create admin function
    public function createNewAdmin(Request $request)
    {
        $this->checkValidation($request);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
        ]);
        Alert::success('Success Title', 'New Admin successfully');
        return back();

    }
    // admin list
    public function adminListPage()
    {
        $admin = User::select('id', 'name', 'nickname', 'email', 'role', 'created_at', 'profile', 'phone', 'provider', 'address')
            ->whereIn('role', ['admin', 'super_admin'])
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['name', 'email'], 'like', '%' . request('searchKey') . '%');
            })
            ->paginate(3);
        return view('admin.account.adminList', compact('admin'));
    }

    // admin delete
    public function adminDelete($id)
    {
        User::where('id', $id)->delete();
        Alert::success('Success Title', 'Admin deleted successfully');
        return back();
    }
    // user list
    public function userList()
    {
        $user = User::select('id', 'name', 'nickname', 'email', 'role', 'created_at', 'profile', 'phone', 'provider', 'address')
            ->where('role', 'user')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['name', 'email'], 'like', '%' . request('searchKey') . '%');
            })
            ->paginate(3);
        return view('admin.user.userList', compact('user'));
    }

    public function userDelete($id)
    {
        User::where('id', $id)->delete();
        Alert::success('Success Title', 'User deleted successfully');
        return back();
    }

    private function checkValidation($request)
    {
        $rules = [
            'name'            => 'required',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|min:6|max:20',
            'confirmPassword' => 'required|same:password',
        ];
        $messages = [
            'name'                 => 'အမည်အကွက် လိုအပ်သည်။',
            'email'                => 'Email အကွက် လိုအပ်သည်။',
            'password'             => 'Password အကွက် လိုအပ်သည်။',
            'confirmPassword'      => 'Confirm Password အကွက် လိုအပ်သည်။',
            'confirmPassword.same' => 'Password နှင့် Confirm Password မကိုက်ညီပါ။',
        ];
        $request->validate($rules, $messages);
    }
}
