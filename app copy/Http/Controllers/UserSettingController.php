<?php

namespace App\Http\Controllers;

use App\Actions\UpdateOrCreateUserSettings;
use App\Http\Requests\UserSettingRequest;

class UserSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserSettingRequest $request)
    {
        UpdateOrCreateUserSettings::run($request->user(), $request->validated('settings'));

        return back();
    }
}
