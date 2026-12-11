<?php

namespace App\Exceptions;

use App\Support\PesanErrorDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        /*
         | Jaring pengaman global untuk error database.
         | Setiap QueryException dari request yang mengubah data (POST/PUT/
         | PATCH/DELETE) diubah menjadi redirect kembali ke form dengan
         | input lama + pesan flash ramah, sehingga aplikasi TIDAK crash dan
         | pengguna tidak melihat pesan SQL mentah.
         | Error tetap dicatat ke storage/logs/laravel.log untuk developer.
         */
        $this->renderable(function (QueryException $e, Request $request) {
            if ($request->isMethod('GET') || $request->expectsJson()) {
                return null;   // biarkan ditangani normal (halaman 500 ramah)
            }

            [$field, $pesan] = PesanErrorDatabase::terjemahkan($e);

            $redirect = back()->withInput($request->except($this->dontFlash))->with('error', $pesan);

            return $field ? $redirect->withErrors([$field => $pesan]) : $redirect;
        });
    }
}
