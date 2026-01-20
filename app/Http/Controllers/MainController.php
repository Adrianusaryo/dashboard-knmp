<?php

namespace App\Http\Controllers;

use App\Models\ContractLocation;
use App\Models\Locations;
use App\Models\MasterWork;

class MainController extends Controller
{
    public function index()
    {
        $master_work = MasterWork::paginate(10);
        $locations = ContractLocation::get();

        return view('pages.admin', ['masterWork' => $master_work, 'locations' => $locations]);
    }
}
