<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;

Route::get("/", function() {
  return view("welcome");
});

Route::get('/login', [LoginController::class, "index"])->name("login.index");
Route::post("/login", [LoginController::class, "login"])->name("login.login");

// ✅ ミドルウェア
// → ログインしていない場合はdashboardページにはアクセスできないようにする
// group → 複数のルートに共通する設定をまとめて適用するための機能
//         ここでは、全て authミドルウェアを通す
// bootstrap/app.phpで、ログインしていない場合、つまり認証に引っかかった場合は、
// login.indexにリダイレクトさせるように記述
Route::middleware(["auth"])->group(function() {
  // ダッシュボード
  Route::get("/dashboard", function () {
    return view("login.dashboard");
  })->name("dashboard");

  // ログアウト
  Route::post("/logout", [LoginController::class, "logout"])->name("login.logout");

});

