<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exhibitor;
use Illuminate\Routing\Controller as BaseController;

class ExhibitorController extends BaseController
{
    public function index(Request $request)
    {
        $query = Exhibitor::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }

        if ($request->has('country')) {
            $query->where('country', $request->input('country'));
        }

        if ($request->has('category')) {
            $query->where('category', $request->input('category'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $name = ucwords(strtolower(trim($request->input('name'))));
        $country = ucwords(strtolower(trim($request->input('country'))));
        $category = ucwords(strtolower(trim($request->input('category'))));
        $website = trim($request->input('website') ?? '');

        // Check for duplicate
        $existing = Exhibitor::where('name', $name)
                             ->where('country', $country)
                             ->where('category', $category)
                             ->first();

        if ($existing) {
            return response()->json(['message' => 'An exhibitor with the same Name, Country, and Category already exists'], 409);
        }

        $exhibitor = Exhibitor::create([
            'name' => $name,
            'country' => $country,
            'category' => $category,
            'website' => $website,
        ]);

        return response()->json($exhibitor, 201);
    }

    public function show($id)
    {
        $exhibitor = Exhibitor::find($id);
        if (!$exhibitor) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($exhibitor);
    }

    public function update(Request $request, $id)
    {
        $exhibitor = Exhibitor::find($id);
        if (!$exhibitor) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $name = ucwords(strtolower(trim($request->input('name', $exhibitor->name))));
        $country = ucwords(strtolower(trim($request->input('country', $exhibitor->country))));
        $category = ucwords(strtolower(trim($request->input('category', $exhibitor->category))));
        $website = trim($request->input('website', $exhibitor->website) ?? '');

        // Check for duplicate (excluding current exhibitor)
        $existing = Exhibitor::where('id', '!=', $id)
                             ->where('name', $name)
                             ->where('country', $country)
                             ->where('category', $category)
                             ->first();

        if ($existing) {
            return response()->json(['message' => 'An exhibitor with the same Name, Country, and Category already exists'], 409);
        }

        $exhibitor->update([
            'name' => $name,
            'country' => $country,
            'category' => $category,
            'website' => $website,
        ]);

        return response()->json($exhibitor);
    }

    public function destroy($id)
    {
        $exhibitor = Exhibitor::find($id);
        if (!$exhibitor) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $exhibitor->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
