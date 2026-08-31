<?php

// ⭐️ bootstrapフォルダ → Laravelアプリケーションを起動するための準備をする場所

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
// ✅ ルーティングが発生する時の処理
->withRouting(
  web: __DIR__.'/../routes/web.php', // webページのルーティングはweb.phpを使うという設定
  commands: __DIR__.'/../routes/console.php',
  health: '/up',
)
// ✅ Laravel全体におけるミドルウェアの設定 → ミドルウェアの仕組みそのもおのを設定
// ※ Route::middlewareは、特定のルートにミドルウェアを適用している
->withMiddleware(function (Middleware $middleware): void {
  // ログインしていないユーザーは、login.indexにレダイレクトさせる
  $middleware->redirectGuestsTo(function() {
    return route("login.index");
  });

})
// ✅ 何か例外が起きた時の処理
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
    );
})->create();
