<?php
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->namespace('User\Auth')->name('user.')->group(function () {

    Route::controller('LoginController')->group(function(){
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');
        Route::get('logout', 'logout')->middleware('auth')->withoutMiddleware('guest')->name('logout');
    });

    Route::controller('RegisterController')->group(function(){
        Route::get('register', 'showRegistrationForm')->name('register');
        Route::post('register', 'register')->middleware('registration.status');
        Route::post('check-mail', 'checkUser')->name('checkUser')->withoutMiddleware('guest');
    });

    Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function(){
        Route::get('reset', 'showLinkRequestForm')->name('request');
        Route::post('email', 'sendResetCodeEmail')->name('email');
        Route::get('code-verify', 'codeVerify')->name('code.verify');
        Route::post('verify-code', 'verifyCode')->name('verify.code');
    });
    Route::controller('ResetPasswordController')->group(function(){
        Route::post('password/reset', 'reset')->name('password.update');
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
    });
});

Route::middleware('auth')->name('user.')->group(function () {
    //authorization
    Route::namespace('User')->controller('AuthorizationController')->group(function(){
        Route::get('authorization', 'authorizeForm')->name('authorization');
        Route::get('resend/verify/{type}', 'sendVerifyCode')->name('send.verify.code');
        Route::post('verify/email', 'emailVerification')->name('verify.email');
        Route::post('verify/mobile', 'mobileVerification')->name('verify.mobile');
        Route::post('verify/g2fa', 'g2faVerification')->name('go2fa.verify');
    });

    Route::middleware(['check.status'])->group(function () {

        Route::get('user/data', 'User\UserController@userData')->name('data');
        Route::post('user/data/submit', 'User\UserController@userDataSubmit')->name('data.submit');

        Route::middleware('registration.complete')->namespace('User')->group(function () {

            Route::controller('UserController')->group(function(){
                Route::get('dashboard', 'home')->name('home');

                //2FA
                Route::get('twofactor', 'show2faForm')->name('twofactor');
                Route::post('twofactor/enable', 'create2fa')->name('twofactor.enable');
                Route::post('twofactor/disable', 'disable2fa')->name('twofactor.disable');

                //Report
                Route::any('deposit/history', 'depositHistory')->name('deposit.history');
                Route::get('transactions','transactions')->name('transactions');

                Route::get('attachment-download/{fil_hash}','attachmentDownload')->name('attachment.download');
            });


            // escrow
            Route::controller('EscrowController')->prefix('escrow')->name('escrow.')->group(function(){
                Route::get('new','create')->name('new');
                Route::post('new','info')->name('info');
                Route::get('information','submitInformation')->name('submitInformation');
                Route::post('information','store');

                Route::get('list','my_list')->name('list');
                Route::get('get-offer-list','get_offer_list')->name('get.offer.list');
                Route::get('details/{id}','details')->name('details');
                Route::post('details/{id}','sendMessage')->name('message');
                Route::get('details/conversations/{id}','conversations')->name('conversations');
                Route::post('details/conversations/{id}','sendMessage')->name('conversations');

                Route::get('accepted/{id}','accepted')->name('accepted');
                Route::get('cancel/{id}','cancel')->name('cancel');
                Route::get('dispatch/{id}','dispatch')->name('dispatch');
                Route::any('dispute','dispute')->name('dispute');

                Route::get('milestone/{id}','milestone')->name('milestone');
                Route::post('milestone/{id}','addMilestone')->name('milestone');

                Route::get('{type?}','my_list')->name('list');
            });


            //Profile setting
            Route::controller('ProfileController')->group(function(){
                Route::get('profile/setting', 'profile')->name('profile.setting');
                Route::post('profile/setting', 'submitProfile');
                Route::get('change-password', 'changePassword')->name('change.password');
                Route::post('change-password', 'submitPassword');
                Route::post('profile-image', 'profileUpdate')->name('profile.update');
            });


            // Withdraw
            Route::controller('WithdrawController')->prefix('withdraw')->name('withdraw')->group(function(){
                Route::get('/', 'withdrawMoney');
                Route::post('/', 'withdrawStore')->name('.money');
                Route::get('preview', 'withdrawPreview')->name('.preview');
                Route::post('preview', 'withdrawSubmit')->name('.submit');
                Route::get('history', 'withdrawLog')->name('.history');
            });
        });

        // Payment
        // Route::middleware('registration.complete')->name('deposit.')->prefix('deposit')->controller('Gateway\PaymentController')->group(function(){
        //     Route::any('/', 'deposit')->name('index');
        //     Route::post('insert', 'depositInsert')->name('insert');
        //     Route::get('confirm', 'depositConfirm')->name('confirm');
        //     Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
        //     Route::post('manual', 'manualDepositUpdate')->name('manual.update');

        //     Route::any('paynow','paynow')->name('paynow');
        // });





        Route::middleware('registration.complete')->name('deposit.')->controller('Gateway\PaymentController')->group(function () {
            Route::prefix('deposit')->group(function () {
                Route::any('/', 'deposit')->name('index');
                Route::post('insert', 'depositInsert')->name('insert');
                Route::get('confirm', 'depositConfirm')->name('confirm');

                Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
                Route::post('manual', 'manualDepositUpdate')->name('manual.update');
            });

            Route::any('paynow/{id}', 'paynow')->name('paynow');
        });


    });
});
