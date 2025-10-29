<?php 

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller {
    public function index(Request $request, $category) {
        $resources = Resource::where('category', $category)->orderBy('name')->get();
        return view('resources.index', compact('resources','category'));
    }

    public function show(Resource $resource) {
        $reservations = $resource->reservations()->where('end_time','>=', now())->orderBy('start_time')->get();
        return view('resources.show', compact('resource','reservations'));
    }

    // Admin actions (store/update/destroy) - add authorize checks or middleware
    public function store(Request $request) {
        $this->authorize('manageResources', Resource::class);

        $data = $request->validate([
            'name'=>'required|string',
            'category'=>'required|in:car,lrm,conference',
            'type'=>'nullable|string',
            'capacity'=>'nullable|integer',
            'meta'=>'nullable|array',
            'description'=>'nullable|string',
        ]);
        $data['meta'] = $data['meta'] ?? null;
        Resource::create($data);
        return back()->with('success','Resource created.');
    }

    public function update(Request $request, Resource $resource) {
        $this->authorize('manageResources', $resource);

        $data = $request->validate([
            'name'=>'required|string',
            'type'=>'nullable|string',
            'capacity'=>'nullable|integer',
            'meta'=>'nullable|array',
            'description'=>'nullable|string',
        ]);
        $resource->update($data);
        return back()->with('success','Resource updated.');
    }

    public function destroy(Resource $resource) {
        $this->authorize('manageResources', $resource);
        $resource->delete();
        return back()->with('success','Resource deleted.');
    }
}
