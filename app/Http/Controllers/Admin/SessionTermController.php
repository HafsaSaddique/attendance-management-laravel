<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SessionTerm;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SessionTermController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    /** One page = the form (create or edit) + the list. */
    private function page(?SessionTerm $editing = null)
    {
        return view('admin.session-terms', [
            'terms' => Term::orderBy('id')->get(),
            'sessionTerms' => SessionTerm::with('term')->orderByDesc('session_name')->orderBy('term_id')->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request)
    {
        SessionTerm::create($this->validated($request) + ['is_active' => false]);

        return redirect()->route('admin.session-terms.index')->with('success', 'Created Successfully!');
    }

    public function edit(SessionTerm $sessionTerm)
    {
        return $this->page($sessionTerm);
    }

    public function update(Request $request, SessionTerm $sessionTerm)
    {
        $sessionTerm->update($this->validated($request, $sessionTerm));

        return redirect()->route('admin.session-terms.index')->with('success', 'Updated Successfully!');
    }

    public function destroy(SessionTerm $sessionTerm)
    {
        if ($sessionTerm->attendances()->exists()) {
            return back()->with('error', 'Cannot delete: attendance has already been taken in this session/term.');
        }

        $sessionTerm->delete();

        return redirect()->route('admin.session-terms.index')->with('success', 'Deleted Successfully!');
    }

    /** Make this session/term the only active one. */
    public function activate(SessionTerm $sessionTerm)
    {
        DB::transaction(function () use ($sessionTerm) {
            SessionTerm::where('is_active', true)->update(['is_active' => false]);
            $sessionTerm->update(['is_active' => true]);
        });

        return redirect()->route('admin.session-terms.index')->with('success', 'Activated Successfully!');
    }

    private function validated(Request $request, ?SessionTerm $sessionTerm = null): array
    {
        return $request->validate([
            'session_name' => [
                'required', 'string', 'max:50',
                Rule::unique('session_terms')->where('term_id', $request->input('term_id'))->ignore($sessionTerm),
            ],
            'term_id' => 'required|exists:terms,id',
        ], ['session_name.unique' => 'This Session and Term Already Exists!']);
    }
}
