<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    //

    private $settings;

    public function __construct()
    {
        $this->settings = Setting::first();
    }


    public function index()
    {
        $data['pageTitle'] = "User Dashboard";
        return view('user.index', $data);
    }
}
