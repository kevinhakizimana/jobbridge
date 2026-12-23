<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PipelineController extends Controller
{
    private function rules(): array {
        return [
            'title' => ['required', 'string', 'max:160'],
            'company' => ['required', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:160'],
            'work_mode' => ['required', Rule::in(['remote', 'hybrid', 'onsite'])],
            'stage' => ['required', Rule::in(['saved', 'applied', 'interview', 'offer', 'closed'])],
            'follow_up_on' => ['nullable', 'date_format:Y-m-d'],
            'notes' => ['nullable', 'string', 'max:4000'],
        ];
    }
    public function index() {
        return response()->json(DB::table('job_opportunities')->orderByDesc('updated_at')->get());
    }
    public function store(Request $request) {
        $data = $request->validate($this->rules());
        $id = DB::table('job_opportunities')->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        return response()->json(DB::table('job_opportunities')->find($id), 201);
    }
    public function update(Request $request, int $id) {
        abort_unless(DB::table('job_opportunities')->where('id', $id)->exists(), 404);
        $data = $request->validate($this->rules());
        DB::table('job_opportunities')->where('id', $id)->update($data + ['updated_at' => now()]);
        return response()->json(DB::table('job_opportunities')->find($id));
    }
    public function destroy(int $id) {
        abort_unless(DB::table('job_opportunities')->where('id', $id)->delete(), 404);
        return response()->noContent();
    }
}
