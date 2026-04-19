<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactContoller extends Controller
{
    public function index(){
        $contacts = Contact::orderBy('id', 'desc')->get();
        return view('admin.super-admin.contact.index',compact('contacts'));
    }
}
