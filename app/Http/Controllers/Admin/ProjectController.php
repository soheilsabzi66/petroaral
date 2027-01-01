<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.projects', ['items' => Project::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.project-form', ['item' => new Project]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_fa' => ['required','string','max:160'],
            'title_en' => ['required','string','max:160'],
            'desc_fa' => ['nullable','string'],
            'desc_en' => ['nullable','string'],
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images/projects'), $filename);
            $data['image'] = $filename;
        }
        Project::create($data + ['is_active' => true]);
        return redirect()->route('admin.projects.index', ['locale' => app()->getLocale()])
            ->with('status', __('messages.saved'));
    }

    public function edit($locale, Project $project)
    {
        return view('admin.project-form', ['item' => $project]);
    }

    public function update(Request $request, $locale, Project $project)
    {
        $data = $request->validate([
            'title_fa' => ['required','string','max:160'],
            'title_en' => ['required','string','max:160'],
            'desc_fa' => ['nullable','string'],
            'desc_en' => ['nullable','string'],
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images/projects'), $filename);
            $data['image'] = $filename;
        }
        $project->update($data);
        return back()->with('status', __('messages.saved'));
    }

    public function destroy($locale, Project $project)
    {
        $project->delete();
        return back();
    }
}