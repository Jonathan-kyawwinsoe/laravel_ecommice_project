<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{

    //change password page
    public function changePasswordPage()
    {
        return view('user.profile.userChangePassword');
    }
    //change password
    public function changePassword(Request $request)
    {
        // $this->checkvalidatePassword($request);
        $userPassword = Auth::user()->password;

        if (Hash::check($request->oldPassword, $userPassword)) {
            $this->checkvalidatePassword($request);

            User::where('id', Auth::user()->id)->update([
                'password' => Hash::make($request->newPassword),
            ]);
            Alert::success('အောင်မြင်သည်', 'စကားဝှက် ပြောင်းလဲမှု အောင်မြင်ပါသည်။');
            return redirect()->route('user.home');

        } else {
            Alert::error('မအောင်မြင်ပါ', 'စကားဝှက် မမှန်ပါ။ ထပ်ကြိုးစားပါ။');
            return back();
        }

    }

    // edit profile page
    public function editProfilePage()
    {
        return view('user.profile.userEdit');
    }

    // edit profile
    public function updateProfile(Request $request)
    {
        $this->checkProfileValidation($request);
        $data = $this->getdata($request);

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
        return redirect()->route('user.profileDetail', Auth::user()->id);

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

    // profile Detail

    public function detail($id)
    {
        $user = User::select('id', 'profile', 'name', 'email', 'phone', 'address')->where('id', $id)->first();
        return view('user.profile.detail', compact('user', ));

    }

    //validate password
    private function checkvalidatePassword($request)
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

}
