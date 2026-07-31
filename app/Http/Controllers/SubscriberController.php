<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Subscriber;
use App\Mail\NewsletterWelcome;


class SubscriberController extends Controller
{


    public function store(Request $request)
    {

        $request->validate([

            'email' => 'required|email'

        ]);



        $subscriber = Subscriber::firstOrCreate([

            'email' => $request->email

        ]);




        Mail::to($subscriber->email)

            ->send(new NewsletterWelcome($subscriber->email));




        return back()->with(

            'success',

            'Thank you for subscribing to the FURNI Newsletter!'

        );

    }



    public function index()
    {

        $subscribers = Subscriber::latest()->get();


        return view(
            'admin.newsletter.index',
            compact('subscribers')
        );

    }



    public function destroy($id)
    {

        Subscriber::findOrFail($id)->delete();


        return back();

    }

}