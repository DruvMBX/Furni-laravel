<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;


class ContactMessageController extends Controller
{


    /*
    |--------------------------------------------------------------------------
    | Display Messages
    |--------------------------------------------------------------------------
    */


    public function index()
    {

        $messages = ContactMessage::latest()->get();


        return view('admin.messages.index', compact('messages'));

    }





    /*
    |--------------------------------------------------------------------------
    | View Single Message
    |--------------------------------------------------------------------------
    */


    public function show($id)
    {

        $message = ContactMessage::findOrFail($id);


        return view('admin.messages.show', compact('message'));

    }







    /*
    |--------------------------------------------------------------------------
    | Delete Message
    |--------------------------------------------------------------------------
    */


    public function destroy($id)
    {

        $message = ContactMessage::findOrFail($id);


        $message->delete();


        return back()->with(
            'success',
            'Message deleted successfully'
        );

    }



}