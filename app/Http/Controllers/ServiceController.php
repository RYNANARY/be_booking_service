<?php
namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::orderBy('id','desc')->get();
        return response()->json(['data' => $services], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'duration'     => 'required|integer|min:0',
        ]);

        $service = Service::create($data);

        return response()->json([
            'message' => 'Service created.',
            'data' => $service
        ], 201);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json(['data' => $service], 200);
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        
        if ($request->isMethod('put') && empty($request->input())) {
        $request->request->add($request->all());
        }
        $data = $request->validate([
            'service_name' => 'sometimes|required|string|max:255',
            'price'        => 'sometimes|required|numeric|min:0',
            'duration'     => 'sometimes|required|integer|min:0',
        ]);

        $service->update($data);

        return response()->json([
            'message' => 'Service updated.',
            'data' => $service->fresh()
        ], 200);
    }

    public function destroy(Service $service): JsonResponse
    {
        $service->delete();
        return response()->json(['message' => 'Service deleted.'], 200);
    }
}
