<?php
namespace App\Http\Controllers\Api\V1;

class DestinationsController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $destinations = \App\Models\Dest::all();
        return response()->json(['success' => true, 'data' => $destinations]);
    }

    public function show($id)
    {
        $dest = \App\Models\Dest::findOrFail($id);
        return response()->json(['success' => true, 'data' => $dest]);
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'error' => $validator->errors()], 422);
        }
        $dest = \App\Models\Dest::create($request->only(['name','type','phone','address']));
        return response()->json(['success' => true, 'data' => $dest], \Illuminate\Http\Response::HTTP_CREATED);
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $dest = \App\Models\Dest::findOrFail($id);
        $dest->update($request->only(['name','type','phone','address']));
        return response()->json(['success' => true, 'data' => $dest]);
    }

    public function destroy($id)
    {
        $dest = \App\Models\Dest::findOrFail($id);
        $dest->delete();
        return response()->json(['success' => true]);
    }
}
