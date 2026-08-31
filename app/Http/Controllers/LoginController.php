<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller {
  // アクションを定義
  public function index() {
    return view("login.index");
  }

  // ログイン
  public function login(Request $request) {
    // dd($request->all());
    // ✅ バリデーションを行う
    $validated = $request->validate([
      "email" => "required|email", // 必須、email形式
      "password" => "required",
    ], [
      // index.blade.phpで表示するエラーメッセージ。@error("email")...@enderror
      "email.required" => "メールアドレスを入力してください。",
      "email.email" => "有効なメールアドレスを入植してください。",
      "password.required" => "パスワードを入力してください。",
    ]);

    // ✅ 入力したemail、passwordを、MySQLのデータと照合して正しければログイン状態にする
    if(Auth::attempt($validated)) {
      return redirect()->route("dashboard");
    } else {
      // ログイン失敗時
      // back → 前の画面に戻す
      // withErrors() → 元のページにエラーメッセージを持っていく(セッションに保存する)
      return back()->withErrors([
        // キー => 値。index.blade.phpで、loginで参照する
        "login" => "メールアドレスまたはパスワードが正しくありません。",
      ]);
    }
  }

  // ✅ ログアウト
  public function logout() {
    Auth::logout();
    return redirect()->route("login.index"); // login.login → web.phpに書いたname

  }




}
