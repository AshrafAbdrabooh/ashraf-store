<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfumeController extends Controller
{

    private function perfumes()
    {
        return [
            1 => ['name' => 'عود ملكي', 'category' => 'شرقي', 'price' => 120, 'size' => '100ml',],
            2 => ['name' => 'مسك أبيض', 'category' => 'ناعم', 'price' => 45, 'size' => '50ml',],
            3 => ['name' => 'عنبر دافئ', 'category' => 'خشبي', 'price' => 85, 'size' => '100ml',],
            4 => ['name' => 'ورد طائفي', 'category' => 'زهري', 'price' => 38, 'size' => '50ml',],
            5 => ['name' => 'فانيليا سوداء', 'category' => 'سويت', 'price' => 70, 'size' => '75ml',],
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perfumes = $this->perfumes();
        return view('perfumes.index', compact('perfumes'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $perfumes = $this->perfumes();

        if (!isset($perfumes[$id])) {
            return response()->view('errors.fallback', [], 404);
        }

        $perfume = $perfumes[$id];
        return view('perfumes.show', compact('perfume', 'id'));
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
