<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    //
    function home(){
        return view('index');
    }
    function about(){
        return view('about');
    }
    function premium(){
        return view('premium');
    }
    function resources(){
        return view('resources');
    }
    function contact(){
        return view('contact');
    }
    function register(){
        return view('register');
    }
    function login(){
        return view('login');
    }


    function contact_submit(Request $req){
        // return $req->input();
        $contact=new \App\Models\contact;
        $contact->name=$req->input('name');
        $contact->email=$req->input('email');
        $contact->message=$req->input('message');
        $contact->save();
        return view('/contact');
    }
    function register_submit(Request $req){
        // return $req->input();
        $user=new \App\Models\register;
        $user->name=$req->input('name');
        $user->email=$req->input('email');
        $user->mobile=$req->input('mobile');
        $user->password=$req->input('password');
        $user->save();
        return view('/contact');
    }
}
