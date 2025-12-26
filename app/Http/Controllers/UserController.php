<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function reg(Request $request){
        $request->validate([
            'name'=>['required','regex:/^[А-Яа-яЁё]+$/u'],
            'surname'=>['required','regex:/^[А-Яа-яЁё]+$/u'],
            'patronymic'=>['nullable','regex:/^[А-Яа-яЁё]+$/u'],
            'login'=>['required','regex:/^[A-Za-z]+$/u','unique:users'],
            'email'=>['required','unique:users','email:frc'],
            'password'=>['required','confirmed','min:6'],
            'agree'=>['required']

        ],
            [
                'name.required'=>'Поле обязательно к заполнению',
                'name.regex'=>'Поле может содержать только кириллицу, пробел и тире',
                'surname.required'=>'Поле обязательно к заполнению',
                'surname.regex'=>'Поле может содержать только кириллицу, пробел и тире',
                'patronymic.regex'=>'Поле может содержать только кириллицу, пробел и тире',
                'login.required'=>'Поле обязательно к заполнению',
                'login.regex'=>'Поле может содержать только латиницу, цифры и тире',
                'login.unique'=>'Пользователь с таким логином существует',
                'email.required'=>'Поле обязательно к заполнению',
                'email.unique'=>'Пользователь с такой почтой существует',
                'password.required'=>'Поле обязательно к заполнению',
                'password.confirmed'=>'Поля не совпадают',
                'password.min'=>'Поле должно содержать минимум 6 символов',

            ]);
        $user = new User();
        $user->name=$request->name;
        $user->surname=$request->surname;
        $user->patronymic=$request->patronymic;
        $user->login=$request->login;
        $user->email=$request->email;
        $user->password=md5($request->password);
        $user->save();
        return redirect()->route('welcome');
    }
    public function auth(Request $request){
        $request->validate([
            'login'=>['required'],
            'password'=>['required'],
        ],
        [
            'required'=>'Поле обязательно для заполнения'
        ]);

        $user = User::query()
            ->where('login', $request->login)
            ->where('password', md5($request->password))
            ->first();

        if($user){
            Auth::login($user);
            return redirect()->route('welcome')->with('success', 'Вы авторизованы');
        } else{
            return redirect()->back()->with('error', 'неверный логин или пароль');
        }
    }
    public function logout(){
        Auth::logout();
        return redirect()->route('welcome');
    }
}
