<?php

namespace App\Http\Controllers\OfficeSettings;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfficeSettingsRequest;
use App\Models\OfficeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficeSettingsController extends Controller
{
    protected $model = OfficeSetting::class;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $office_id = Auth::guard('web')->id();
        $office_setting = OfficeSetting::where('office_id', $office_id)->first();
        if(!$office_setting) {
            $office_setting = OfficeSetting::create([
                'office_id'=>$office_id,
                'commission'=>0,
                'min_cost'=>0,
                'kl_cost'=>0,
                'min_balance'=>0,
                'min_waiting'=>0,
                'cost_waiting'=>0,
            ]);
        }
        return view('dashboard.office_settings.edit', compact('office_setting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OfficeSettingsRequest $request)
    {
        $settings = parent::saveModel($request, $this->model, '');
        return $settings;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
