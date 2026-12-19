<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceGroup;
use App\Support\Icons;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The three service cards and the services in each, all on one screen */
class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services', [
            'groups' => ServiceGroup::orderBy('sort')->orderBy('id')->with('services')->get(),
            'icons' => array_keys(Icons::PATHS),
        ]);
    }

    public function storeGroup(Request $request)
    {
        $data = $this->validateGroup($request);
        ServiceGroup::create($data + ['sort' => ServiceGroup::max('sort') + 1]);

        return back()->with('ok', 'Card added.');
    }

    public function updateGroup(Request $request, ServiceGroup $group)
    {
        $group->update($this->validateGroup($request) + ['sort' => (int) $request->input('sort', $group->sort)]);

        return back()->with('ok', 'Saved.');
    }

    public function destroyGroup(ServiceGroup $group)
    {
        $group->delete();

        return back()->with('ok', 'Card deleted, with its services.');
    }

    public function storeService(Request $request, ServiceGroup $group)
    {
        $group->services()->create($this->validateService($request) + ['sort' => $group->services()->max('sort') + 1, 'is_active' => true]);

        return back()->with('ok', 'Service added.');
    }

    public function updateService(Request $request, Service $service)
    {
        $service->update($this->validateService($request) + [
            'is_active' => $request->boolean('is_active'),
            'sort' => (int) $request->input('sort', $service->sort),
        ]);

        return back()->with('ok', 'Saved.');
    }

    public function destroyService(Service $service)
    {
        $service->delete();

        return back()->with('ok', 'Service deleted.');
    }

    protected function validateGroup(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'icon' => ['required', Rule::in(array_keys(Icons::PATHS))],
        ]);
    }

    protected function validateService(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'summary' => ['nullable', 'string', 'max:300'],
        ]);
    }
}
