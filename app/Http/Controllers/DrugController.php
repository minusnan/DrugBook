<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Drug;

class DrugController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
	{
		$search = $request->get('search');
		
		$drugs = Drug::when($search, function ($query, $search) {
			return $query->where('name', 'like', "%{$search}%")
						->orWhere('description', 'like', "%{$search}%");;
		})->latest()->get();

		return view('drugs.index', compact('drugs', 'search'));
	}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
	{
    return view('drugs.create');
	}

    /**
     * Store a newly created resource in storage.
     */
    /**
 * Store a newly created resource in storage.
 */
	public function store(Request $request)
	{
    $validated = $request->validate([
        'name' => 'required|max:255',
        'description' => 'nullable',
        'price' => 'nullable|numeric|min:0'
    ]);

    Drug::create($validated);

    return redirect()->route('drugs.index')->with('success', 'Лекарство успешно добавлено!');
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
    public function edit($id)
	{
		$drug = Drug::find($id);
		return view('drugs.edit', compact('drug'));
	}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
	{
		$validated = $request->validate([
			'name' => 'required|max:255',
			'description' => 'nullable',
			'price' => 'nullable|numeric'
		]);

		Drug::find($id)->update($validated);
		return redirect()->route('drugs.index')->with('success', 'Лекарство обновлено!');
	}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
	{
		Drug::find($id)->delete();
		return redirect()->route('drugs.index')->with('success', 'Лекарство удалено!');
	}
}
