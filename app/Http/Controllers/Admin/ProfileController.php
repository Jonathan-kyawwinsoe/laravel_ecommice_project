<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    //Password change page Page

    public function changePasswordPage()
    {
        return view('admin.profile.changePassword');

    }

    // Edit Profile Page
    public function editProfile()
    {
        return view('admin.profile.editProfile');
    }

    public function detail($id)
    {
        $user = User::select('id', 'profile', 'name', 'email', 'phone', 'address', 'role')->where('id', $id)->first();
        return view('admin.profile.detailprofile', compact('user'));
    }

    // Update Profile
    public function updateProfile(Request $request)
    {
        $this->checkProfileValidation($request);
        $data = $this->getData($request);

        if ($request->hasFile("image")) {
            $oldImage = $request->productImage;

            if (file_exists(public_path() . "/profile/" . Auth::user()->profile) && ! empty($oldImage)) {
                unlink(public_path() . "/profile/" . Auth::user()->profile);
            }
            $fileName = uniqid() . $request->file("image")->getClientOriginalName();
            $request->file("image")->move(public_path() . "/profile", $fileName);
            $data['profile'] = $fileName;
        } else {
            $data['profile'] = $request->productImage;
        }

        User::where('id', Auth::user()->id)->update($data);
        Alert::success('အောင်မြင်သည်', 'ပရိုဖိုင် အချက်အလက်များ ပြင်ဆင်မှု အောင်မြင်ပါသည်။');
        return redirect()->route('profile.detail', Auth::user()->id);

    }

    // change password process
    public function changePassword(Request $request)
    {

        $userRegister = Auth::user()->password;
        if (Hash::check($request->oldPassword, $userRegister)) {
            $this->checkValidation($request);

            User::where('id', Auth::user()->id)->update([
                'password' => Hash::make($request->newPassword),
            ]);
            Alert::success('အောင်မြင်သည်', 'စကားဝှက် ပြောင်းလဲမှု အောင်မြင်ပါသည်။');
            return redirect()->route('admin.dashboard');
        } else {
            Alert::error('မအောင်မြင်ပါ', 'စကားဝှက် မမှန်ပါ။ ထပ်ကြိုးစားပါ။');
            return back();
        }

    }

    // check Velidation
    private function checkValidation($request)
    {
        $rule = [
            'oldPassword'     => 'required',
            'newPassword'     => 'required|min:6|max:12',
            'confirmPassword' => 'required|min:6|max:12|same:newPassword',
        ];
        $message = [
            'oldPassword'          => 'စကားဝှက်ဟောင်းကို ရိုက်ထည့်ဖို့ လိုပါတယ်။',
            'newPassword'          => 'စကားဝှက်အသစ်ကို ရိုက်ထည့်ဖို့ လိုပါတယ်။',
            'confirmPassword'      => 'နောက်တစ်ခါ ရိုက်ထည့်ဖို့ လိုပါတယ်။',
            'confirmPassword.same' => 'စကားဝှက်အသစ်နှင့် ကိုက်ညီမှု မရှိပါ။',
            'newPassword.min'      => 'စကားဝှက်အသစ်မှာ အနည်းဆုံး အက္ခရာ ၆ လုံး ပါရမည်။',
        ];

        $request->validate($rule, $message);
    }
    // check profile validation
    private function checkProfileValidation($request)
    {
        $rule = [
            'name'    => 'required',
            'email'   => 'required|email',
            'phone'   => 'required|numeric',
            'address' => 'required',
        ];
        $message = [
            'name.required'    => 'အမည်ကို ရိုက်ထည့်ဖို့ လိုပါတယ်။',
            'email.required'   => 'အီးမေးလ်ကို ရိုက်ထည့်ဖို့ လိုပါတယ်။',
            'phone.required'   => 'ဖုန်းနံပတ်ကို ရိုက်ထည့်ဖို့ လိုပါတယ်။',
            'address.required' => 'လိပ်စာကို ရိုက်ထည့်ဖို့ လိုပါတယ်။',
        ];

        $request->validate($rule, $message);
    }
    public function getData($request)
    {
        return [
            'profile' => $request->image,
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ];
    }

}
