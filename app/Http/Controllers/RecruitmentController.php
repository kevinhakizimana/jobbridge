<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecruitmentController extends Controller
{
    private function insert(string $table, array $data) {
        $id = DB::table($table)->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        return response()->json(DB::table($table)->find($id), 201);
    }
    public function catalog() {
        return response()->json([
            'companies' => DB::table('companies')->orderBy('name')->get(),
            'candidates' => DB::table('candidates')->orderBy('name')->get(),
            'cvs' => DB::table('candidate_cvs')->select('id','candidate_id','label')->get(),
            'jobs' => DB::table('job_posts')->join('companies','companies.id','=','job_posts.company_id')->select('job_posts.*','companies.name as company_name')->orderByDesc('job_posts.id')->get(),
            'applications' => DB::table('applications')->join('candidates','candidates.id','=','applications.candidate_id')
                ->join('job_posts','job_posts.id','=','applications.job_post_id')->select('applications.*','candidates.name as candidate_name','job_posts.title as job_title')->orderByDesc('applications.id')->get(),
            'interviews' => DB::table('interviews')->orderBy('scheduled_at')->get(),
            'events' => DB::table('application_events')->orderByDesc('id')->limit(200)->get(),
        ]);
    }
    public function company(Request $r) {
        return $this->insert('companies', $r->validate(['name'=>'required|string|max:160','industry'=>'nullable|string|max:100','location'=>'nullable|string|max:160','description'=>'nullable|string|max:4000']));
    }
    public function candidate(Request $r) {
        return $this->insert('candidates', $r->validate(['name'=>'required|string|max:160','email'=>'required|email|max:255|unique:candidates','location'=>'nullable|string|max:160','summary'=>'nullable|string|max:4000','skills'=>'nullable|string|max:4000']));
    }
    public function cv(Request $r) {
        return $this->insert('candidate_cvs', $r->validate(['candidate_id'=>'required|integer|exists:candidates,id','label'=>'required|string|max:120','content'=>'required|string|max:50000']));
    }
    public function job(Request $r) {
        return $this->insert('job_posts', $r->validate([
            'company_id'=>'required|integer|exists:companies,id','title'=>'required|string|max:160',
            'description'=>'required|string|max:10000','requirements'=>'nullable|string|max:10000','skills'=>'nullable|string|max:1000',
            'location'=>'required|string|max:160','work_mode'=>['required',Rule::in(['remote','hybrid','onsite'])],
            'employment_type'=>['required',Rule::in(['full_time','part_time','contract','internship'])],
            'experience'=>'nullable|string|max:40','salary_min'=>'nullable|numeric|min:0','salary_max'=>'nullable|numeric|gte:salary_min',
            'currency'=>'required|string|size:3','deadline'=>'nullable|date_format:Y-m-d','status'=>['required',Rule::in(['draft','published','paused','closed'])]
        ]));
    }
    public function apply(Request $r) {
        $d = $r->validate(['job_post_id'=>'required|integer|exists:job_posts,id','candidate_id'=>'required|integer|exists:candidates,id',
            'candidate_cv_id'=>'required|integer|exists:candidate_cvs,id','cover_letter'=>'required|string|max:10000']);
        return DB::transaction(function () use ($d) {
            $job = DB::table('job_posts')->where('id',$d['job_post_id'])->lockForUpdate()->first();
            abort_unless($job && $job->status === 'published' && (!$job->deadline || $job->deadline >= now()->toDateString()), 409, 'Job is not accepting applications.');
            abort_unless(DB::table('candidate_cvs')->where('id',$d['candidate_cv_id'])->where('candidate_id',$d['candidate_id'])->exists(), 422, 'CV does not belong to candidate.');
            abort_if(DB::table('applications')->where('job_post_id',$d['job_post_id'])->where('candidate_id',$d['candidate_id'])->exists(), 409, 'Already applied.');
            $id = DB::table('applications')->insertGetId($d + ['status'=>'submitted','created_at'=>now(),'updated_at'=>now()]);
            DB::table('application_events')->insert(['application_id'=>$id,'action'=>'submitted','created_at'=>now(),'updated_at'=>now()]);
            return response()->json(DB::table('applications')->find($id), 201);
        });
    }
    public function stage(Request $r, int $id) {
        $d = $r->validate(['status'=>['required',Rule::in(['under_review','shortlisted','interview','assessment','offered','hired','rejected','withdrawn'])], 'note'=>'nullable|string|max:4000']);
        return DB::transaction(function () use ($id,$d) {
            $a = DB::table('applications')->where('id',$id)->lockForUpdate()->first();
            abort_unless($a,404);
            abort_if(in_array($a->status,['hired','rejected','withdrawn']),409,'Application is closed.');
            DB::table('applications')->where('id',$id)->update(['status'=>$d['status'],'updated_at'=>now()]);
            DB::table('application_events')->insert(['application_id'=>$id,'action'=>$d['status'],'note'=>$d['note'] ?? null,'created_at'=>now(),'updated_at'=>now()]);
            return response()->json(DB::table('applications')->find($id));
        });
    }
    public function interview(Request $r) {
        return $this->insert('interviews', $r->validate(['application_id'=>'required|integer|exists:applications,id',
            'scheduled_at'=>'required|date','location'=>'required|string|max:255','type'=>['required',Rule::in(['phone','online','onsite'])]]));
    }
    public function feedback(Request $r, int $id) {
        $d = $r->validate(['feedback'=>'required|string|max:4000']);
        abort_unless(DB::table('interviews')->where('id',$id)->update($d + ['updated_at'=>now()]),404);
        return response()->json(DB::table('interviews')->find($id));
    }
    public function discover(Request $r) {
        $q = DB::table('job_posts')->join('companies','companies.id','=','job_posts.company_id')
            ->where('job_posts.status','published')->where(function ($q) { $q->whereNull('deadline')->orWhere('deadline','>=',now()->toDateString()); })
            ->select('job_posts.*','companies.name as company_name');
        if ($r->filled('q')) $q->where('job_posts.title','like','%'.substr($r->string('q')->toString(),0,160).'%');
        foreach (['work_mode','employment_type','location','experience'] as $field) if ($r->filled($field)) $q->where('job_posts.'.$field,substr($r->string($field)->toString(),0,160));
        return response()->json($q->orderByDesc('job_posts.id')->paginate(20));
    }
    public function jobStatus(Request $r, int $id) {
        $d = $r->validate(['status'=>['required',Rule::in(['draft','published','paused','closed'])]]);
        abort_unless(DB::table('job_posts')->where('id',$id)->update($d + ['updated_at'=>now()]),404);
        return response()->json(DB::table('job_posts')->find($id));
    }
}
